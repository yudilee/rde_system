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
.info-table td { padding: 2px 5px; font-size: 9pt; }
.info-table td:first-child { width: 120px; font-weight: bold; }
.info-table .right { text-align: right; }
.items-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
.items-table th { background: #eee; border: 1px solid #000; padding: 5px; font-size: 9pt; text-align: center; }
.items-table td { border: 1px solid #000; padding: 4px 5px; font-size: 9pt; }
.items-table .right { text-align: right; }
.items-table .center { text-align: center; }
.total-row td { font-weight: bold; padding-top: 8px; font-size: 10pt; }
.footer { margin-top: 30px; font-size: 9pt; }
.signatures { margin-top: 40px; width: 100%; }
.signatures td { text-align: center; padding: 0 20px; font-size: 9pt; }
.signatures .line { padding-top: 50px; border-top: 1px solid #000; display: inline-block; width: 150px; }
</style>
</head>
<body>
<div class="header">
    <h1>RDE Inventory System</h1>
    <p>Jl. Raya Industri No. 1, Jakarta</p>
    <p>Telp: (021) 12345678</p>
</div>
<div class="title">INVOICE / FAKTUR</div>
<table class="info-table">
    <tr><td>Invoice No</td><td>: {{ $voucher_number }}</td><td class="right">Date: {{ \Carbon\Carbon::parse($voucher_date)->format('d/m/Y') }}</td></tr>
    <tr><td>Customer</td><td>: {{ $customer_name ?? '-' }}</td><td class="right">Type: {{ $transaction_type }}</td></tr>
    <tr><td>Reference</td><td>: {{ $reference_voucher ?? '-' }}</td><td></td></tr>
</table>
<table class="items-table">
    <thead>
        <tr>
            <th width="8%">No</th>
            <th width="15%">Part #</th>
            <th width="30%">Description</th>
            <th width="10%">Qty</th>
            <th width="15%">Unit Price</th>
            <th width="22%">Amount</th>
        </tr>
    </thead>
    <tbody>
        @forelse($items as $i => $item)
        <tr>
            <td class="center">{{ $i + 1 }}</td>
            <td>{{ $item->part_number }}</td>
            <td>{{ $item->description }}</td>
            <td class="right">{{ number_format($item->quantity, 2) }}</td>
            <td class="right">{{ number_format($item->net_price, 0) }}</td>
            <td class="right">{{ number_format($item->amount, 0) }}</td>
        </tr>
        @empty
        <tr><td colspan="6" class="center">No items</td></tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr class="total-row">
            <td colspan="5" class="right">Total Amount</td>
            <td class="right">{{ number_format($items->sum('amount'), 0) }}</td>
        </tr>
    </tfoot>
</table>
<div class="footer">Printed on: {{ now()->format('d/m/Y H:i') }}</div>
<table class="signatures">
    <tr>
        <td><div class="line">Delivery</div></td>
        <td><div class="line">Finance</div></td>
        <td><div class="line">Received By</div></td>
    </tr>
</table>
</body>
</html>
