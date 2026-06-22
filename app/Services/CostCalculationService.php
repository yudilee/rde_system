<?php

namespace App\Services;

use App\Helpers\DbHelper;
use App\Models\FifoLayer;
use App\Models\AverageCost;
use App\Models\TransactionDetail;
use App\Models\TransactionHeader;
use App\Models\Part;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CostCalculationService
{
    private array $afQty = [];
    private array $afPrc = [];
    private int $maxRow = 0;
    private int $curRow = 0;
    private float $avgQty = 0;
    private float $avgPrc = 0;
    private string $currentPart = '';
    private string $period = '';
    private string $periodLike = '';
    private array $errors = [];

    public function calculate(string $period): array
    {
        $this->period = $period;
        $this->periodLike = substr($period, 0, 4) . '-' . substr($period, 4, 2) . '%';
        $this->errors = [];

        // Mark period as calculating
        DB::table('period_closings')->updateOrInsert(
            ['period' => $period],
            ['status' => 'calculating', 'updated_at' => now()]
        );

        DB::transaction(function () use ($period) {
            $this->resetTransactionCosts();
            $this->loadInitialFifoAvg();
            $this->processTransactions();
            $this->updateHeaderTotals();
            $this->saveSnapshotForNextPeriod();
        });

        // Update period status with results
        DB::table('period_closings')->where('period', $period)->update([
            'status'                  => 'calculated',
            'calculation_errors'      => json_encode($this->errors),
            'transactions_processed'  => DB::table('transaction_details')
                ->where('voucher_date', 'like', $this->periodLike)
                ->whereNull('deleted_at')
                ->count(),
            'calculated_at'           => now(),
            'updated_at'              => now(),
        ]);

        return $this->errors;
    }

    private function resetTransactionCosts(): void
    {
        TransactionDetail::where('voucher_date', 'like', $this->periodLike)
            ->where('transaction_type1', 'O')
            ->whereNull('deleted_at')
            ->update(['fifo_cost' => 0, 'avg_cost' => 0]);
    }

    /**
     * Load FIFO layers and average costs from the previous period's snapshot.
     * Replaces the old SQLite-only ATTACH DATABASE approach.
     */
    private function loadInitialFifoAvg(): void
    {
        $prevPeriod = $this->getPrevPeriod($this->period);

        // Clear current live FIFO layers and load from previous period snapshot
        DB::table('fifo_layers')->delete();

        $fifoRows = DB::table('fifo_period_snapshots')
            ->where('period', $prevPeriod)
            ->orderBy('part_number')
            ->orderBy('layer_sequence')
            ->get();

        if ($fifoRows->isNotEmpty()) {
            $inserts = $fifoRows->map(fn($r) => [
                'part_number' => $r->part_number,
                'quantity'    => $r->quantity,
                'unit_cost'   => $r->unit_cost,
                'total_cost'  => $r->total_cost,
                'created_at'  => now(),
                'updated_at'  => now(),
            ])->toArray();

            // Insert in chunks to avoid packet size limits
            foreach (array_chunk($inserts, 500) as $chunk) {
                DB::table('fifo_layers')->insert($chunk);
            }
        }

        // Load average costs from previous period snapshot
        DB::table('average_costs')->delete();

        $avgRows = DB::table('average_cost_snapshots')
            ->where('period', $prevPeriod)
            ->get();

        if ($avgRows->isNotEmpty()) {
            $inserts = $avgRows->map(fn($r) => [
                'part_number' => $r->part_number,
                'quantity'    => $r->quantity,
                'unit_cost'   => $r->unit_cost,
                'created_at'  => now(),
                'updated_at'  => now(),
            ])->toArray();

            foreach (array_chunk($inserts, 500) as $chunk) {
                DB::table('average_costs')->insert($chunk);
            }
        }
    }

    private function processTransactions(): void
    {
        $transactions = TransactionDetail::where('voucher_date', 'like', $this->periodLike)
            ->whereNull('deleted_at')
            ->orderBy('part_number')
            ->orderBy('voucher_date')
            ->orderBy('id')
            ->get();

        $this->currentPart = '';

        foreach ($transactions as $trx) {
            if ($trx->part_number !== $this->currentPart) {
                if ($this->currentPart !== '') {
                    $this->saveFifo();
                }
                $this->currentPart = $trx->part_number;
                $this->loadFifo($trx->part_number);
            }

            $part = Part::where('part_number', $trx->part_number)->first();
            if ($part && $part->status_flags && strlen($part->status_flags) >= 3 && substr($part->status_flags, 2, 1) === '*') {
                continue;
            }

            if ($trx->status === 'C') {
                $trx->fifo_cost = $trx->quantity * ($this->afPrc[$this->curRow] ?? 0);
                $trx->avg_cost = $trx->quantity * $this->avgPrc;
                $trx->save();
                continue;
            }

            match ($trx->transaction_type2) {
                '00', '20', '22', '17' => $this->addFifo($trx),
                '09' => $this->vndRet($trx),
                '10', '11' => $this->subFifo($trx),
                '18', '19' => $this->salRet($trx),
                '21', '23', '24' => $this->subFifo($trx),
                default => null,
            };
        }

        if ($this->currentPart !== '') {
            $this->saveFifo();
        }
    }

    private function loadFifo(string $partNumber): void
    {
        $this->maxRow = 0;
        $this->curRow = 1;
        $this->afQty = [];
        $this->afPrc = [];
        $this->avgQty = 0;
        $this->avgPrc = 0;

        $layers = FifoLayer::where('part_number', $partNumber)->orderBy('id')->get();
        foreach ($layers as $layer) {
            $this->maxRow++;
            $this->afQty[$this->maxRow] = (float) $layer->quantity;
            $this->afPrc[$this->maxRow] = (float) $layer->unit_cost;
        }

        $avg = AverageCost::where('part_number', $partNumber)->first();
        if ($avg) {
            $this->avgQty = (float) $avg->quantity;
            $this->avgPrc = (float) $avg->unit_cost;
        }
    }

    private function saveFifo(): void
    {
        FifoLayer::where('part_number', $this->currentPart)->delete();

        for ($i = $this->curRow; $i <= $this->maxRow; $i++) {
            if (($this->afQty[$i] ?? 0) > 0) {
                FifoLayer::create([
                    'part_number' => $this->currentPart,
                    'quantity' => $this->afQty[$i],
                    'unit_cost' => $this->afPrc[$i],
                    'total_cost' => $this->afQty[$i] * $this->afPrc[$i],
                ]);
            }
        }

        AverageCost::updateOrCreate(
            ['part_number' => $this->currentPart],
            ['quantity' => $this->avgQty, 'unit_cost' => $this->avgPrc]
        );

        Part::where('part_number', $this->currentPart)->update([
            'avg_cost' => $this->avgPrc,
        ]);
    }

    private function addFifo(TransactionDetail $trx): void
    {
        $fifoPrc = $trx->net_price > 0 ? $trx->net_price : round($trx->fifo_cost / max($trx->quantity, 0.001), 2);
        $fifoVal = $trx->amount > 0 ? $trx->amount : $trx->fifo_cost;

        if ($this->maxRow >= 1 && ($this->afQty[$this->maxRow] ?? 0) < 0) {
            $this->afQty[$this->maxRow] = ($this->afQty[$this->maxRow] ?? 0) + $trx->quantity;
            $this->afPrc[$this->maxRow] = $fifoPrc;
        } elseif ($this->maxRow >= 1 && ($this->afPrc[$this->maxRow] ?? 0) == $fifoPrc) {
            $this->afQty[$this->maxRow] = ($this->afQty[$this->maxRow] ?? 0) + $trx->quantity;
            if ($this->curRow > $this->maxRow) {
                $this->curRow = $this->maxRow;
            }
        } else {
            $this->maxRow++;
            $this->afQty[$this->maxRow] = $trx->quantity;
            $this->afPrc[$this->maxRow] = $fifoPrc;
        }

        if (($this->avgQty + $trx->quantity) < 0.01) {
            $this->errors[] = "{$trx->part_number} {$trx->description} {$trx->voucher_number} Qty:{$trx->quantity} Num.Ov.";
            $this->avgPrc = $fifoVal / max($trx->quantity, 0.001);
        } else {
            $this->avgPrc = (($this->avgQty * $this->avgPrc) + $fifoVal) / ($this->avgQty + $trx->quantity);
        }
        $this->avgQty += $trx->quantity;

        if (!empty($trx->amount)) {
            $trx->fifo_cost = $trx->amount;
            $trx->avg_cost = $trx->amount;
            $trx->save();
        }
    }

    private function subFifo(TransactionDetail $trx): void
    {
        $totQty = $trx->quantity;
        $totFif = 0;

        while ($totQty > 0) {
            if ($this->curRow > $this->maxRow) {
                $this->errors[] = "{$trx->part_number} {$trx->description} {$trx->voucher_number} {$totQty} Neg.Stock";
                break;
            }
            if ($totQty <= ($this->afQty[$this->curRow] ?? 0)) {
                $totFif += $totQty * ($this->afPrc[$this->curRow] ?? 0);
                $this->afQty[$this->curRow] = ($this->afQty[$this->curRow] ?? 0) - $totQty;
                $totQty = 0;
            } else {
                $totFif += ($this->afQty[$this->curRow] ?? 0) * ($this->afPrc[$this->curRow] ?? 0);
                $totQty -= $this->afQty[$this->curRow] ?? 0;
                $this->afQty[$this->curRow] = 0;
                $this->curRow++;
            }
        }

        $this->avgQty -= $trx->quantity;

        $trx->fifo_cost = $totFif;
        $trx->avg_cost = $this->avgPrc * $trx->quantity;
        $trx->save();
    }

    private function vndRet(TransactionDetail $trx): void
    {
        $totQty = $trx->quantity;
        $totFif = 0;
        $retPrc = 0;

        $ref = TransactionDetail::where('transaction_type2', '00')
            ->where('voucher_number', $trx->reference_voucher)
            ->where('part_number', $trx->part_number)
            ->first();

        if ($ref) {
            $retPrc = (float) $ref->net_price;
        } else {
            $this->errors[] = "Vnd.Retour {$trx->voucher_number} {$trx->part_number} - Receipt {$trx->reference_voucher} not found.";
        }

        $key = array_search($retPrc, $this->afPrc);
        while ($key !== false && $totQty > 0) {
            if (($this->afQty[$key] ?? 0) >= $totQty) {
                $this->afQty[$key] -= $totQty;
                $totFif += $totQty * ($this->afPrc[$key] ?? 0);
                $totQty = 0;
            } else {
                $totQty -= $this->afQty[$key] ?? 0;
                $totFif += ($this->afQty[$key] ?? 0) * ($this->afPrc[$key] ?? 0);
                $this->afQty[$key] = 0;
                $this->afPrc[$key] = 0;
                $key = array_search($retPrc, $this->afPrc, true);
            }
        }

        while ($totQty > 0) {
            if ($this->curRow > $this->maxRow) {
                $this->errors[] = "{$trx->part_number} {$trx->description} {$trx->voucher_number} {$totQty} Neg.Stock";
                break;
            }
            if ($totQty <= ($this->afQty[$this->curRow] ?? 0)) {
                $totFif += $totQty * ($this->afPrc[$this->curRow] ?? 0);
                $this->afQty[$this->curRow] -= $totQty;
                $totQty = 0;
            } else {
                $totFif += ($this->afQty[$this->curRow] ?? 0) * ($this->afPrc[$this->curRow] ?? 0);
                $totQty -= $this->afQty[$this->curRow] ?? 0;
                $this->afQty[$this->curRow] = 0;
                $this->curRow++;
            }
        }

        if ($totQty > 0) {
            $this->errors[] = "Vnd.Retour {$trx->voucher_number} {$trx->part_number} - Price not found.";
        } else {
            $trx->fifo_cost = $totFif;
            $this->avgQty -= $trx->quantity;
            $trx->avg_cost = $this->avgPrc * $trx->quantity;
            $trx->save();
        }
    }

    private function salRet(TransactionDetail $trx): void
    {
        $fifoPrc = $trx->quantity > 0 ? round($trx->fifo_cost / $trx->quantity, 2) : 0;

        if ($this->maxRow >= 1 && ($this->afQty[$this->maxRow] ?? 0) < 0) {
            $this->afQty[$this->maxRow] = ($this->afQty[$this->maxRow] ?? 0) + $trx->quantity;
            $this->afPrc[$this->maxRow] = $fifoPrc;
        } elseif ($this->maxRow > 1 && ($this->afPrc[$this->maxRow] ?? 0) == $fifoPrc) {
            $this->afQty[$this->maxRow] = ($this->afQty[$this->maxRow] ?? 0) + $trx->quantity;
            if ($this->curRow > $this->maxRow) {
                $this->curRow = $this->maxRow;
            }
        } else {
            $this->maxRow++;
            $this->afQty[$this->maxRow] = $trx->quantity;
            $this->afPrc[$this->maxRow] = $fifoPrc;
        }

        $trx->avg_cost = $trx->quantity > 0 ? round($trx->fifo_cost / $trx->quantity, 2) : 0;

        if (($this->avgQty + $trx->quantity) < 0.01) {
            $this->errors[] = "{$trx->part_number} {$trx->description} {$trx->voucher_number} Qty:{$trx->quantity} Num.Ov.";
            $this->avgPrc = $trx->avg_cost;
        } else {
            $this->avgPrc = (($this->avgQty * $this->avgPrc) + $trx->avg_cost) / ($this->avgQty + $trx->quantity);
        }
        $this->avgQty += $trx->quantity;
        $trx->save();
    }

    private function updateHeaderTotals(): void
    {
        if (!Schema::hasColumn('transaction_headers', 'total_fifo_cost')) {
            return;
        }

        $totals = TransactionDetail::where('voucher_date', 'like', $this->periodLike)
            ->whereNull('deleted_at')
            ->selectRaw("(transaction_type2 || voucher_number) as vch_key, SUM(fifo_cost) as tot_fif, SUM(avg_cost) as tot_avg")
            ->groupBy('voucher_number', 'transaction_type2')
            ->get();

        foreach ($totals as $row) {
            if ($row->voucher_number === null) continue;
            TransactionHeader::where('voucher_number', $row->voucher_number)
                ->update(['total_fifo_cost' => $row->tot_fif, 'total_avg_cost' => $row->tot_avg]);
        }
    }

    /**
     * Save end-of-period FIFO layers and average costs as a snapshot for the next period.
     * Uses DB-agnostic snapshot tables instead of filesystem .dbf/.csv files.
     */
    private function saveSnapshotForNextPeriod(): void
    {
        $nextPeriod = $this->getNextPeriod($this->period);

        // Overwrite any existing snapshot for the next period
        DB::table('fifo_period_snapshots')->where('period', $nextPeriod)->delete();
        DB::table('average_cost_snapshots')->where('period', $nextPeriod)->delete();

        // Also snapshot the CURRENT period (for audit / reopen purposes)
        DB::table('fifo_period_snapshots')->where('period', $this->period)->delete();
        DB::table('average_cost_snapshots')->where('period', $this->period)->delete();

        // Save current FIFO layers as the next-period opening balance
        $layers = DB::table('fifo_layers')
            ->whereNull('deleted_at')
            ->orderBy('part_number')
            ->orderBy('id')
            ->get();

        $fifoInserts = [];
        $layerSeqMap = [];
        foreach ($layers as $layer) {
            $seq = ($layerSeqMap[$layer->part_number] ?? 0) + 1;
            $layerSeqMap[$layer->part_number] = $seq;

            $fifoInserts[] = [
                'period'         => $nextPeriod,
                'part_number'    => $layer->part_number,
                'layer_sequence' => $seq,
                'quantity'       => $layer->quantity,
                'unit_cost'      => $layer->unit_cost,
                'total_cost'     => $layer->total_cost,
                'created_at'     => now(),
                'updated_at'     => now(),
            ];
        }

        foreach (array_chunk($fifoInserts, 500) as $chunk) {
            DB::table('fifo_period_snapshots')->insert($chunk);
        }

        // Save current average costs as next-period opening balance
        $averages = DB::table('average_costs')
            ->whereNull('deleted_at')
            ->get();

        $avgInserts = $averages->map(fn($avg) => [
            'period'      => $nextPeriod,
            'part_number' => $avg->part_number,
            'quantity'    => $avg->quantity,
            'unit_cost'   => $avg->unit_cost,
            'created_at'  => now(),
            'updated_at'  => now(),
        ])->toArray();

        foreach (array_chunk($avgInserts, 500) as $chunk) {
            DB::table('average_cost_snapshots')->insert($chunk);
        }

        // Also keep a snapshot of the current period's state for audit trail
        $currentPeriodFifo = array_map(fn($r) => array_merge($r, ['period' => $this->period]), $fifoInserts);
        $currentPeriodAvg  = array_map(fn($r) => array_merge($r, ['period' => $this->period]), $avgInserts);

        foreach (array_chunk($currentPeriodFifo, 500) as $chunk) {
            DB::table('fifo_period_snapshots')->insert($chunk);
        }
        foreach (array_chunk($currentPeriodAvg, 500) as $chunk) {
            DB::table('average_cost_snapshots')->insert($chunk);
        }
    }

    private function getPrevPeriod(string $period): string
    {
        $y = (int) substr($period, 0, 4);
        $m = (int) substr($period, 4, 2);
        $m--;
        if ($m < 1) { $m = 12; $y--; }
        return sprintf('%04d%02d', $y, $m);
    }

    private function getNextPeriod(string $period): string
    {
        $y = (int) substr($period, 0, 4);
        $m = (int) substr($period, 4, 2);
        $m++;
        if ($m > 12) { $m = 1; $y++; }
        return sprintf('%04d%02d', $y, $m);
    }
}
