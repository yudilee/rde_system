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
.section-title { font-size: 11pt; font-weight: bold; margin: 15px 0 5px 0; border-bottom: 1px solid #999; padding-bottom: 3px; }
.info-table { width: 100%; margin-bottom: 10px; }
.info-table td { padding: 2px 5px; font-size: 9pt; vertical-align: top; }
.info-table td:first-child { width: 120px; font-weight: bold; }
.info-table .right { text-align: right; }
.items-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
.items-table th { background: #eee; border: 1px solid #000; padding: 5px; font-size: 9pt; text-align: center; }
.items-table td { border: 1px solid #000; padding: 4px 5px; font-size: 9pt; }
.items-table .right { text-align: right; }
.items-table .center { text-align: center; }
.footer { margin-top: 20px; font-size: 9pt; }
.signatures { margin-top: 40px; width: 100%; }
.signatures td { text-align: center; padding: 0 30px; font-size: 9pt; }
.signatures .line { padding-top: 50px; border-top: 1px solid #000; display: inline-block; width: 150px; }
.note-box { border: 1px solid #999; padding: 8px; margin: 10px 0; font-size: 9pt; min-height: 40px; }
</style>
</head>
<body>
<div class="header">
    <h1>RDE Inventory System</h1>
    <p>Jl. Raya Industri No. 1, Jakarta</p>
</div>
<div class="title">SURAT PERINTAH KERJA (SPK)</div>
<div class="section-title">Job Order Information</div>
<table class="info-table">
    <tr><td>Job Number</td><td>: {{ $job->job_number }}-{{ $job->job_type }}</td><td class="right">Date: {{ $job->job_date ? \Carbon\Carbon::parse($job->job_date)->format('d/m/Y') : '-' }}</td></tr>
    <tr><td>Contract</td><td>: {{ $job->contract_number ?? '-' }}</td><td class="right">Status: {{ $job->status ?? '-' }}</td></tr>
    <tr><td>Units</td><td>: {{ $job->units ?? 0 }}</td><td class="right">Finished: {{ $job->units_finished ?? 0 }}</td></tr>
    <tr><td>Chassis</td><td>: {{ $job->chassis ?? '-' }}</td><td class="right">Police #: {{ $job->police_number ?? '-' }}</td></tr>
</table>
<div class="section-title">Customer</div>
<table class="info-table">
    <tr><td>Code</td><td>: {{ $job->customer_code ?? '-' }}</td></tr>
    <tr><td>Name</td><td>: {{ $job->customer_name ?? '-' }}</td></tr>
    <tr><td>Address</td><td>: {{ $job->customer_address ?? '-' }}, {{ $job->customer_city ?? '' }}</td></tr>
</table>
@if($details && $details->count() > 0)
<div class="section-title">Job Details</div>
<table class="items-table">
    <thead>
        <tr>
            <th width="8%">Unit</th>
            <th width="15%">Engineer</th>
            <th width="18%">Product</th>
            <th width="12%">Chassis</th>
            <th width="12%">Police #</th>
            <th width="15%">Receive Date</th>
            <th width="20%">Total Cost</th>
        </tr>
    </thead>
    <tbody>
        @foreach($details as $d)
        <tr>
            <td class="center">{{ $d->job_unit }}</td>
            <td>{{ $d->engineer }}</td>
            <td>{{ $d->product }}</td>
            <td>{{ $d->chassis }}</td>
            <td>{{ $d->police_number }}</td>
            <td class="center">{{ $d->receive_date ? \Carbon\Carbon::parse($d->receive_date)->format('d/m/Y') : '' }}</td>
            <td class="right">{{ number_format($d->total_cost, 0) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif
@if($job->notes)
<div class="section-title">Notes</div>
<div class="note-box">{{ $job->notes }}</div>
@endif
<div class="footer">Printed on: {{ now()->format('d/m/Y H:i') }}</div>
<table class="signatures">
    <tr>
        <td><div class="line">Workshop</div></td>
        <td><div class="line">Supervisor</div></td>
        <td><div class="line">Customer</div></td>
    </tr>
</table>
</body>
</html>
