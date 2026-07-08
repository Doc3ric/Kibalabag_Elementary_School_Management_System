<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size:10px; color:#1e293b; margin:0; padding:20px; }
    .header { text-align:center; border-bottom:2px solid #1e3a5f; padding-bottom:10px; margin-bottom:14px; }
    .school-name { font-size:14px; font-weight:bold; color:#1e3a5f; text-transform:uppercase; }
    .doc-title { font-size:11px; color:#3b82f6; font-weight:bold; margin-top:2px; }
    .section-info { margin-bottom:10px; }
    .section-info td { padding:2px 8px; }
    table.list { width:100%; border-collapse:collapse; }
    table.list th {
        background:#1e3a5f; color:white; padding:6px 8px;
        text-align:left; font-size:9px; text-transform:uppercase;
    }
    table.list td { padding:5px 8px; border-bottom:1px solid #e2e8f0; }
    table.list tr:nth-child(even) td { background:#f8fafc; }
    .paid    { background:#dcfce7; color:#15803d; padding:2px 7px; border-radius:3px; font-weight:bold; font-size:9px; }
    .partial { background:#fef9c3; color:#854d0e; padding:2px 7px; border-radius:3px; font-weight:bold; font-size:9px; }
    .unpaid  { background:#fee2e2; color:#b91c1c; padding:2px 7px; border-radius:3px; font-weight:bold; font-size:9px; }
    .footer { text-align:center; margin-top:16px; font-size:8px; color:#94a3b8; border-top:1px solid #e2e8f0; padding-top:8px; }
</style>
</head>
<body>
<div class="header">
    <div class="school-name">{{ $schoolName }}</div>
    <div class="doc-title">Section Payment Status List — SY {{ $schoolYear->name }}</div>
</div>

<table class="section-info">
    <tr>
        <td><strong>Grade Level:</strong> {{ $section->grade_level === 'kinder' ? 'Kinder' : 'Grade ' . $section->grade_level }}</td>
        <td><strong>Section:</strong> {{ $section->name }}</td>
        <td><strong>Adviser:</strong> {{ $section->adviser_name }}</td>
        <td><strong>Date Printed:</strong> {{ now()->format('M d, Y') }}</td>
    </tr>
    <tr>
        <td colspan="4">
            <strong>PTA Fee:</strong>
            {{ $fee ? '₱' . number_format($fee->amount, 2) . ' — ' . $fee->description : 'No fee set' }}
        </td>
    </tr>
</table>

<table class="list">
    <thead>
        <tr>
            <th>#</th>
            <th>Student Name</th>
            <th style="text-align:right;">Total Paid</th>
            <th style="text-align:right;">Balance</th>
            <th>Status</th>
            <th>OR Number(s)</th>
        </tr>
    </thead>
    <tbody>
    @php $totalPaid = 0; @endphp
    @foreach($students as $i => $s)
    @php
        $feeId   = $fee?->id;
        $paid    = $feeId ? $s->totalPaid($feeId) : 0;
        $balance = $feeId ? $s->balanceFor($feeId) : ($fee?->amount ?? 0);
        $status  = $feeId ? $s->paymentStatusFor($feeId) : 'Unpaid';
        $orNums  = $feeId ? $s->payments->where('pta_fee_id', $feeId)->pluck('or_number')->implode(', ') : '—';
        $totalPaid += $paid;
    @endphp
    <tr>
        <td>{{ $i+1 }}</td>
        <td><strong>{{ $s->full_name }}</strong></td>
        <td style="text-align:right;">₱{{ number_format($paid, 2) }}</td>
        <td style="text-align:right;{{ $balance>0?'color:#b91c1c;':'' }}">₱{{ number_format($balance, 2) }}</td>
        <td><span class="{{ strtolower($status) }}">{{ $status }}</span></td>
        <td style="font-size:8px;color:#64748b;">{{ $orNums }}</td>
    </tr>
    @endforeach
    </tbody>
    <tfoot>
        <tr style="background:#1e3a5f;color:white;font-weight:bold;">
            <td colspan="2" style="padding:6px 8px;">TOTAL — {{ $students->count() }} students</td>
            <td style="text-align:right;padding:6px 8px;">₱{{ number_format($totalPaid, 2) }}</td>
            <td colspan="3"></td>
        </tr>
    </tfoot>
</table>

<div class="footer">
    {{ $schoolName }} · Printed by PTA Fee Management · {{ now()->format('F d, Y g:i A') }}
</div>
</body>
</html>
