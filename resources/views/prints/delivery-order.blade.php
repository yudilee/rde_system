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
<div class="title">DELIVERY ORDER / SURAT JALAN</div>
<table class="info-table">
    <tr><td>DO Number</td><td>: {{ $voucher_number }}</td><td class="right">Date: {{ \Carbon\Carbon::parse($voucher_date)->format('d/m/Y') }}</td></tr>
    <tr><td>Customer/Vendor</td><td>: {{ $party_name ?? '-' }}</td><td class="right">Reference: {{ $reference_voucher ?? '-' }}</td></tr>
    <tr><td>Type</td><td>: {{ $transaction_type }}</td><td></td></tr>
</table>
<table class="items-table">
    <thead>
        <tr>
            <th width="8%">No</th>
            <th width="15%">Part #</th>
            <th width="30%">Description</th>
            <th width="10%">Qty</th>
            <th width="12%">Unit</th>
            <th width="25%">Notes</th>
        </tr>
    </thead>
    <tbody>
        @forelse($items as $i => $item)
        <tr>
            <td class="center">{{ $i + 1 }}</td>
            <td>{{ $item->part_number }}</td>
            <td>{{ $item->description }}</td>
            <td class="right">{{ number_format($item->quantity, 2) }}</td>
            <td class="center">{{ $item->unit ?? 'pcs' }}</td>
            <td>{{ $item->notes ?? '' }}</td>
        </tr>
        @empty
        <tr><td colspan="6" class="center">No items</td></tr>
        @endforelse
    </tbody>
</table>
<div class="footer">Printed on: {{ now()->format('d/m/Y H:i') }}</div>
<table class="signatures">
    <tr>
        <td><div class="line">Delivered By</div></td>
        <td><div class="line">Driver</div></td>
        <td><div class="line">Received By</div></td>
    </tr>
</table>
</body>
</html>
