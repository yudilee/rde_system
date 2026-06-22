<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<style>
body { font-family: sans-serif; font-size: 10pt; margin: 0; padding: 20px; }
.header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
.header h1 { margin: 0; font-size: 16pt; text-transform: uppercase; }
.header p { margin: 2px 0; font-size: 9pt; }
.title { text-align: center; font-size: 14pt; font-weight: bold; margin: 15px 0; text-decoration: underline; }
.info-table { width: 100%; margin-bottom: 15px; }
.info-table td { padding: 2px 5px; font-size: 9pt; vertical-align: top; }
.info-table td:first-child { width: 120px; font-weight: bold; }
.info-table .right { text-align: right; }
.items-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
.items-table th { background: #eee; border: 1px solid #000; padding: 5px; font-size: 9pt; text-align: center; }
.items-table td { border: 1px solid #000; padding: 4px 5px; font-size: 9pt; }
.items-table .right { text-align: right; }
.items-table .center { text-align: center; }
.total-row td { font-weight: bold; padding-top: 8px; font-size: 10pt; }
.footer { margin-top: 20px; font-size: 9pt; }
.signatures { margin-top: 40px; width: 100%; }
.signatures td { text-align: center; padding: 0 30px; font-size: 9pt; }
.signatures .line { padding-top: 50px; border-top: 1px solid #000; display: inline-block; width: 150px; }
</style>
</head>
<body>
<div class="header">
    <h1>RDE Inventory System</h1>
    <p>Jl. Raya Industri No. 1, Jakarta</p>
</div>
<div class="title">PURCHASE ORDER</div>
<table class="info-table">
    <tr><td>PO Number</td><td>: {{ $header->voucher_number }}</td><td class="right">Date: {{ $header->voucher_date ? \Carbon\Carbon::parse($header->voucher_date)->format('d/m/Y') : '-' }}</td></tr>
    <tr><td>Vendor</td><td>: {{ $header->vendor_code }} - {{ $header->vendor_name }}</td><td class="right">Status: {{ $header->status ?? '-' }}</td></tr>
    <tr><td>Reference</td><td>: {{ $header->reference_voucher ?? '-' }}</td><td></td></tr>
</table>
<table class="items-table">
    <thead>
        <tr>
            <th width="8%">No</th>
            <th width="15%">Part #</th>
            <th width="28%">Description</th>
            <th width="10%">Qty</th>
            <th width="13%">Unit Price</th>
            <th width="10%">Disc %</th>
            <th width="16%">Amount</th>
        </tr>
    </thead>
    <tbody>
        @forelse($details as $i => $d)
        <tr>
            <td class="center">{{ $i + 1 }}</td>
            <td>{{ $d->part_number }}</td>
            <td>{{ $d->description }}</td>
            <td class="right">{{ number_format($d->quantity, 2) }}</td>
            <td class="right">{{ number_format($d->unit_price, 0) }}</td>
            <td class="right">{{ number_format($d->discount_percent, 1) }}%</td>
            <td class="right">{{ number_format($d->amount, 0) }}</td>
        </tr>
        @empty
        <tr><td colspan="7" class="center">No items</td></tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr class="total-row">
            <td colspan="6" class="right">Total Amount</td>
            <td class="right">{{ number_format($details->sum('amount'), 0) }}</td>
        </tr>
    </tfoot>
</table>
@if($header->notes)
<div style="margin:10px 0;font-size:9pt;"><strong>Notes:</strong> {{ $header->notes }}</div>
@endif
<div class="footer">Printed on: {{ now()->format('d/m/Y H:i') }}</div>
<table class="signatures">
    <tr>
        <td><div class="line">Requested By</div></td>
        <td><div class="line">Approved By</div></td>
        <td><div class="line">Received By</div></td>
    </tr>
</table>
</body>
</html>
