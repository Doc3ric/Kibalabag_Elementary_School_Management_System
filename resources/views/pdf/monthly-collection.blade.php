<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
    @page { margin: 20mm 18mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; margin: 0; }
    .header { text-align: center; border-bottom: 2px solid #0d9488; padding-bottom: 10px; margin-bottom: 14px; }
    .logo { width: 48px; height: 48px; }
    .school-name { font-size: 15px; font-weight: bold; color: #1e293b; text-transform: uppercase; letter-spacing: 0.03em; margin-top: 6px; }
    .doc-title { font-size: 11px; color: #0d9488; font-weight: bold; margin-top: 3px; letter-spacing: 0.04em; }
    .meta { font-size: 8.5px; color: #64748b; margin-top: 2px; }
    .summary-row { width: 100%; margin-bottom: 12px; }
    .summary-row td { padding: 4px 12px 4px 0; font-size: 10px; }
    .label { color: #64748b; font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.04em; display: block; margin-bottom: 1px; }
    .value { font-weight: bold; color: #1e293b; font-size: 12px; }
    table.payments { width: 100%; border-collapse: collapse; }
    table.payments th {
        background: #0d9488; color: #fff; padding: 7px 8px;
        font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.05em; text-align: left;
    }
    table.payments th.right { text-align: right; }
    table.payments td { padding: 6px 8px; border-bottom: 1px solid #f1f5f9; font-size: 9.5px; }
    table.payments td.right { text-align: right; }
    table.payments tr:nth-child(even) td { background: #f0fdfa; }
    .totals-row td { background: #0f172a !important; color: #fff; font-weight: bold; font-size: 10.5px; padding: 8px; }
    .footer { text-align: center; margin-top: 18px; font-size: 8px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 8px; }
</style>
</head>
<body>

<div class="header">
    <img src="{{ public_path('images/logo.png') }}" class="logo" alt="Logo">
    <div class="school-name">{{ $schoolName }}</div>
    <div class="doc-title">Monthly Collection Report — {{ $monthLabel }}</div>
    <div class="meta">
        School Year: <strong>{{ $selectedYear?->name ?? 'N/A' }}</strong>
        &nbsp;|&nbsp; Generated: {{ $generatedAt }}
    </div>
</div>

<table class="summary-row">
    <tr>
        <td>
            <span class="label">Total Transactions</span>
            <span class="value">{{ $payments->count() }}</span>
        </td>
        <td>
            <span class="label">Total Collected</span>
            <span class="value" style="color:#0d9488;">₱{{ number_format($totalAmount, 2) }}</span>
        </td>
        <td>
            <span class="label">Period</span>
            <span class="value" style="font-size:10px;">{{ $monthLabel }}</span>
        </td>
    </tr>
</table>

@if($payments->isNotEmpty())
<table class="payments">
    <thead>
        <tr>
            <th>#</th>
            <th>Date</th>
            <th>OR Number</th>
            <th>Student</th>
            <th>Grade</th>
            <th>Section</th>
            <th class="right">Amount (₱)</th>
            <th>Received By</th>
        </tr>
    </thead>
    <tbody>
    @foreach($payments as $i => $p)
    <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $p->date_paid->format('M d, Y') }}</td>
        <td style="color:#0d9488;font-weight:bold;">{{ $p->or_number }}</td>
        <td><strong>{{ $p->student?->full_name ?? '—' }}</strong></td>
        <td>{{ $p->student?->grade_label ?? '—' }}</td>
        <td>{{ $p->student?->section?->name ?? '—' }}</td>
        <td class="right" style="color:#15803d;font-weight:bold;">₱{{ number_format($p->amount_paid, 2) }}</td>
        <td style="font-size:8.5px;">{{ $p->received_by }}</td>
    </tr>
    @endforeach
    </tbody>
    <tfoot>
        <tr class="totals-row">
            <td colspan="6"><strong>TOTAL — {{ $payments->count() }} transaction(s)</strong></td>
            <td class="right">₱{{ number_format($totalAmount, 2) }}</td>
            <td></td>
        </tr>
    </tfoot>
</table>
@else
<p style="text-align:center;color:#64748b;padding:30px;">No payment records found for this period.</p>
@endif

<div class="footer">
    {{ $schoolName }} &bull; PTA Fee Management System &bull; Printed {{ $generatedAt }}
</div>
</body>
</html>
