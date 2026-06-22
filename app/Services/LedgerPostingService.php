<?php

namespace App\Services;

use App\Models\Ledger;
use App\Models\AccountMapping;
use App\Models\TransactionDetail;
use App\Models\AccountsPayable;
use App\Models\AccountsReceivable;
use App\Models\VendorPayment;
use App\Models\CustomerPayment;
use Illuminate\Support\Facades\DB;

class LedgerPostingService
{
    /**
     * Resolve account code from mappings or return fallback.
     */
    protected function getAccount(string $type, string $fallback): string
    {
        return AccountMapping::where('transaction_type', $type)->value('account_code') ?: $fallback;
    }

    /**
     * Post general ledger entries for an inventory transaction.
     */
    public function postTransaction(TransactionDetail $trx): void
    {
        // First reverse any existing postings with this detail's reference or ID
        $this->reversePosting($trx->voucher_number, $trx->id);

        $amount = (float) ($trx->amount ?: ($trx->quantity * $trx->unit_price));
        if ($amount <= 0) {
            return;
        }

        $partAccount = $trx->part?->account_code ?: $this->getAccount('13', '11300'); // 11300: Inventory default

        DB::transaction(function () use ($trx, $amount, $partAccount) {
            if ($trx->transaction_type1 === 'I') {
                // Inbound: Debit Inventory, Credit Mapped Offset
                $offsetAccount = $this->getAccount($trx->transaction_type2, '21000'); // default AP/GRIR clearing

                // Debit entry
                Ledger::create([
                    'account_code'   => $partAccount,
                    'description'    => "Inventory Inbound ({$trx->transaction_type2}) - Part {$trx->part_number}",
                    'reference'      => $trx->voucher_number,
                    'reference_date' => $trx->voucher_date ? $trx->voucher_date->format('Y-m-d') : now()->format('Y-m-d'),
                    'amount'         => $amount, // Positive = Debit
                    'transaction_id' => $trx->id,
                    'flag'           => 'I',
                ]);

                // Credit entry
                Ledger::create([
                    'account_code'   => $offsetAccount,
                    'description'    => "Inventory Inbound Offset ({$trx->transaction_type2}) - Part {$trx->part_number}",
                    'reference'      => $trx->voucher_number,
                    'reference_date' => $trx->voucher_date ? $trx->voucher_date->format('Y-m-d') : now()->format('Y-m-d'),
                    'amount'         => -$amount, // Negative = Credit
                    'transaction_id' => $trx->id,
                    'flag'           => 'I',
                ]);
            } else {
                // Outbound: Debit Mapped Offset, Credit Inventory
                $offsetAccount = $this->getAccount($trx->transaction_type2, '51200'); // default WIP/Cost

                // Debit entry
                Ledger::create([
                    'account_code'   => $offsetAccount,
                    'description'    => "Inventory Outbound ({$trx->transaction_type2}) - Part {$trx->part_number}",
                    'reference'      => $trx->voucher_number,
                    'reference_date' => $trx->voucher_date ? $trx->voucher_date->format('Y-m-d') : now()->format('Y-m-d'),
                    'amount'         => $amount, // Positive = Debit
                    'transaction_id' => $trx->id,
                    'flag'           => 'O',
                ]);

                // Credit entry
                Ledger::create([
                    'account_code'   => $partAccount,
                    'description'    => "Inventory Outbound Offset ({$trx->transaction_type2}) - Part {$trx->part_number}",
                    'reference'      => $trx->voucher_number,
                    'reference_date' => $trx->voucher_date ? $trx->voucher_date->format('Y-m-d') : now()->format('Y-m-d'),
                    'amount'         => -$amount, // Negative = Credit
                    'transaction_id' => $trx->id,
                    'flag'           => 'O',
                ]);
            }
        });
    }

    /**
     * Post general ledger entries for an AP Invoice.
     */
    public function postAPInvoice(AccountsPayable $ap): void
    {
        $this->reversePosting($ap->voucher_number);

        $total = (float) $ap->total_amount;
        $tax = (float) $ap->tax_amount;
        $net = $total - $tax;

        $apAccount = $this->getAccount('AP', '21100'); // Accounts Payable liability
        $taxAccount = $this->getAccount('TAX_IN', '11400'); // Tax Input
        $clearingAccount = $this->getAccount('00', '21000'); // AP clearing

        DB::transaction(function () use ($ap, $total, $tax, $net, $apAccount, $taxAccount, $clearingAccount) {
            // Debit Inventory Clearing / AP Clearing
            Ledger::create([
                'account_code'   => $clearingAccount,
                'description'    => "AP Invoice Net - Vendor {$ap->vendor_code}",
                'reference'      => $ap->voucher_number,
                'reference_date' => $ap->voucher_date ? $ap->voucher_date->format('Y-m-d') : now()->format('Y-m-d'),
                'amount'         => $net,
                'flag'           => 'D',
            ]);

            // Debit Tax (Tax Input) if greater than 0
            if ($tax > 0) {
                Ledger::create([
                    'account_code'   => $taxAccount,
                    'description'    => "AP Invoice Tax - Vendor {$ap->vendor_code}",
                    'reference'      => $ap->voucher_number,
                    'reference_date' => $ap->voucher_date ? $ap->voucher_date->format('Y-m-d') : now()->format('Y-m-d'),
                    'amount'         => $tax,
                    'flag'           => 'D',
                ]);
            }

            // Credit Accounts Payable
            Ledger::create([
                'account_code'   => $apAccount,
                'description'    => "AP Invoice Total - Vendor {$ap->vendor_code}",
                'reference'      => $ap->voucher_number,
                'reference_date' => $ap->voucher_date ? $ap->voucher_date->format('Y-m-d') : now()->format('Y-m-d'),
                'amount'         => -$total,
                'flag'           => 'C',
            ]);
        });
    }

    /**
     * Post general ledger entries for an AR Invoice.
     */
    public function postARInvoice(AccountsReceivable $ar): void
    {
        $this->reversePosting($ar->voucher_number);

        $total = (float) $ar->total_amount;
        $tax = (float) $ar->tax_amount;
        $net = $total - $tax;

        $arAccount = $this->getAccount('AR', '11200'); // Accounts Receivable asset
        $taxAccount = $this->getAccount('TAX', '21200'); // Tax Output liability
        $revenueAccount = $this->getAccount('11', '41100'); // Sales Revenue

        DB::transaction(function () use ($ar, $total, $tax, $net, $arAccount, $taxAccount, $revenueAccount) {
            // Debit Accounts Receivable
            Ledger::create([
                'account_code'   => $arAccount,
                'description'    => "AR Invoice Total - Customer {$ar->customer_code}",
                'reference'      => $ar->voucher_number,
                'reference_date' => $ar->voucher_date ? $ar->voucher_date->format('Y-m-d') : now()->format('Y-m-d'),
                'amount'         => $total,
                'flag'           => 'D',
            ]);

            // Credit Tax (Tax Output) if greater than 0
            if ($tax > 0) {
                Ledger::create([
                    'account_code'   => $taxAccount,
                    'description'    => "AR Invoice Tax - Customer {$ar->customer_code}",
                    'reference'      => $ar->voucher_number,
                    'reference_date' => $ar->voucher_date ? $ar->voucher_date->format('Y-m-d') : now()->format('Y-m-d'),
                    'amount'         => -$tax,
                    'flag'           => 'C',
                ]);
            }

            // Credit Revenue
            Ledger::create([
                'account_code'   => $revenueAccount,
                'description'    => "AR Invoice Revenue - Customer {$ar->customer_code}",
                'reference'      => $ar->voucher_number,
                'reference_date' => $ar->voucher_date ? $ar->voucher_date->format('Y-m-d') : now()->format('Y-m-d'),
                'amount'         => -$net,
                'flag'           => 'C',
            ]);
        });
    }

    /**
     * Post general ledger entries for payments.
     */
    public function postPayment(mixed $pmt): void
    {
        $reference = $pmt->payment_code ?: $pmt->voucher_number;
        $this->reversePosting($reference);

        $amount = (float) $pmt->amount;
        if ($amount <= 0) {
            return;
        }

        $cashAccount = $this->getAccount('CASH', '11100');

        if ($pmt instanceof VendorPayment) {
            $apAccount = $this->getAccount('AP', '21100');

            DB::transaction(function () use ($pmt, $amount, $apAccount, $cashAccount, $reference) {
                // Debit Accounts Payable (liability decreases)
                Ledger::create([
                    'account_code'   => $apAccount,
                    'description'    => "Vendor Payment - Vendor {$pmt->vendor_code}",
                    'reference'      => $reference,
                    'reference_date' => $pmt->payment_date ? $pmt->payment_date->format('Y-m-d') : now()->format('Y-m-d'),
                    'amount'         => $amount,
                    'flag'           => 'D',
                ]);

                // Credit Cash/Bank (asset decreases)
                Ledger::create([
                    'account_code'   => $cashAccount,
                    'description'    => "Vendor Payment Cash - Vendor {$pmt->vendor_code}",
                    'reference'      => $reference,
                    'reference_date' => $pmt->payment_date ? $pmt->payment_date->format('Y-m-d') : now()->format('Y-m-d'),
                    'amount'         => -$amount,
                    'flag'           => 'C',
                ]);
            });
        } elseif ($pmt instanceof CustomerPayment) {
            $arAccount = $this->getAccount('AR', '11200');

            DB::transaction(function () use ($pmt, $amount, $arAccount, $cashAccount, $reference) {
                // Debit Cash/Bank (asset increases)
                Ledger::create([
                    'account_code'   => $cashAccount,
                    'description'    => "Customer Payment Cash - Customer {$pmt->customer_code}",
                    'reference'      => $reference,
                    'reference_date' => $pmt->payment_date ? $pmt->payment_date->format('Y-m-d') : now()->format('Y-m-d'),
                    'amount'         => $amount,
                    'flag'           => 'D',
                ]);

                // Credit Accounts Receivable (asset decreases)
                Ledger::create([
                    'account_code'   => $arAccount,
                    'description'    => "Customer Payment - Customer {$pmt->customer_code}",
                    'reference'      => $reference,
                    'reference_date' => $pmt->payment_date ? $pmt->payment_date->format('Y-m-d') : now()->format('Y-m-d'),
                    'amount'         => -$amount,
                    'flag'           => 'C',
                ]);
            });
        }
    }

    /**
     * Reverse any ledger postings for a given reference.
     */
    public function reversePosting(string $reference, ?int $transactionId = null): void
    {
        $query = Ledger::where('reference', $reference);
        if ($transactionId !== null) {
            $query->orWhere('transaction_id', $transactionId);
        }
        $query->delete();
    }
}
