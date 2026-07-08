<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
    @page { margin: 20mm 18mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; margin: 0; }
    .header { text-align: center; border-bottom: 2px solid #b91c1c; padding-bottom: 10px; margin-bottom: 14px; }
    .logo { width: 48px; height: 48px; }
    .school-name { font-size: 15px; font-weight: bold; color: #1e293b; text-transform: uppercase; letter-spacing: 0.03em; margin-top: 6px; }
    .doc-title { font-size: 11px; color: #b91c1c; font-weight: bold; margin-top: 3px; letter-spacing: 0.04em; }
    .meta { font-size: 8.5px; color: #64748b; margin-top: 2px; }
    .count-badge { background: #fee2e2; color: #b91c1c; font-weight: bold; padding: 3px 10px; border-radius: 4px; display: inline-block; margin-bottom: 10px; font-size: 10px; }
    table.students { width: 100%; border-collapse: collapse; }
    table.students th {
        background: #b91c1c; color: #fff; padding: 7px 8px;
        font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.05em; text-align: left;
    }
    table.students th.right { text-align: right; }
    table.students td { padding: 6px 8px; border-bottom: 1px solid #f1f5f9; font-size: 9.5px; }
    table.students td.right { text-align: right; }
    table.students tr:nth-child(even) td { background: #fef2f2; }
    .grade-header td { background: #1e293b !important; color: #fff; font-weight: bold; font-size: 9px; padding: 4px 8px; }
    .status-partial { background: #fef9c3; color: #854d0e; padding: 2px 7px; border-radius: 3px; font-weight: bold; font-size: 8.5px; }
    .status-unpaid  { background: #fee2e2; color: #b91c1c; padding: 2px 7px; border-radius: 3px; font-weight: bold; font-size: 8.5px; }
    .footer { text-align: center; margin-top: 18px; font-size: 8px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 8px; }
</style>
</head>
<body>

<div class="header">
    <img src="{{ public_path('images/logo.png') }}" class="logo" alt="Logo">
    <div class="school-name">{{ $schoolName }}</div>
    <div class="doc-title">Unpaid / Partial Parents Report</div>
    <div class="meta">
        School Year: <strong>{{ $selectedYear?->name ?? 'N/A' }}</strong>
        &nbsp;|&nbsp; PTA Fee: <strong>₱{{ $fee ? number_format($fee->amount, 2) : 'N/A' }}</strong>
        &nbsp;|&nbsp; Generated: {{ $generatedAt }}
    </div>
</div>

<div class="count-badge">{{ $parents->count() }} parent(s) with outstanding balance</div>

@if($parents->isNotEmpty())
<table class="students">
    <thead>
        <tr>
            <th>#</th>
            <th>Parent Name</th>
            <th>Children Enrolled</th>
            <th class="right">Fee Amount (₱)</th>
            <th class="right">Amount Paid (₱)</th>
            <th class="right">Balance (₱)</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    @php $count = 1; @endphp
    @foreach($parents as $p)
        @php
            $feeId = $fee?->id;
            $paid  = $feeId ? $p->payments->sum('amount_paid') : 0;
            $bal   = $feeId ? max(0, $fee->amount - $paid) : 0;
            $status = $paid <= 0 ? 'Unpaid' : 'Partial';
        @endphp
        <tr>
            <td>{{ $count++ }}</td>
            <td><strong>{{ $p->full_name }}</strong></td>
            <td>
                @foreach($p->children as $c)
                    <div>&bull; {{ $c->first_name }} ({{ $c->grade_label }})</div>
                @endforeach
            </td>
            <td class="right">₱{{ number_format($fee?->amount ?? 0, 2) }}</td>
            <td class="right" style="color:#15803d;">₱{{ number_format($paid, 2) }}</td>
            <td class="right" style="color:#b91c1c;font-weight:bold;">₱{{ number_format($bal, 2) }}</td>
            <td><span class="status-{{ strtolower($status) }}">{{ $status }}</span></td>
        </tr>
    @endforeach
    </tbody>
</table>
@else
<p style="text-align:center;color:#64748b;padding:30px;">No unpaid or partial parents found.</p>
@endif

<div class="footer">
    {{ $schoolName }} &bull; PTA Fee Management System &bull; Printed {{ $generatedAt }}
</div>
</body>
</html>
