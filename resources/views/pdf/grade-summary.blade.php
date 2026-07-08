<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
    @page { margin: 20mm 18mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; margin: 0; }
    .header { text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; margin-bottom: 14px; }
    .logo { width: 48px; height: 48px; }
    .school-name { font-size: 15px; font-weight: bold; color: #1e293b; text-transform: uppercase; letter-spacing: 0.03em; margin-top: 6px; }
    .doc-title { font-size: 11px; color: #4f46e5; font-weight: bold; margin-top: 3px; letter-spacing: 0.04em; }
    .meta { font-size: 8.5px; color: #64748b; margin-top: 2px; }
    .summary-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 14px; margin-bottom: 14px; }
    .summary-grid { width: 100%; }
    .summary-grid td { padding: 4px 12px; font-size: 10px; }
    .label { color: #64748b; font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.04em; display: block; margin-bottom: 1px; }
    .value { font-weight: bold; color: #1e293b; font-size: 12px; }
    .value-green { color: #15803d; }
    .value-red   { color: #b91c1c; }
    table.grades { width: 100%; border-collapse: collapse; }
    table.grades th {
        background: #4f46e5; color: #fff; padding: 7px 10px;
        font-size: 9px; text-transform: uppercase; letter-spacing: 0.05em; text-align: left;
    }
    table.grades th.right { text-align: right; }
    table.grades td { padding: 7px 10px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
    table.grades td.right { text-align: right; }
    table.grades tr:nth-child(even) td { background: #f8fafc; }
    .bar-wrap { background: #e2e8f0; border-radius: 4px; height: 8px; width: 120px; display: inline-block; vertical-align: middle; }
    .bar-fill  { background: #4f46e5; border-radius: 4px; height: 8px; display: inline-block; }
    .pct-label { font-size: 8.5px; color: #4f46e5; font-weight: bold; margin-left: 4px; }
    .totals-row td { background: #0f172a !important; color: #fff; font-weight: bold; font-size: 10.5px; padding: 8px 10px; }
    .footer { text-align: center; margin-top: 18px; font-size: 8px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 8px; }
</style>
</head>
<body>

<div class="header">
    <img src="{{ public_path('images/logo.png') }}" class="logo" alt="Logo">
    <div class="school-name">{{ $schoolName }}</div>
    <div class="doc-title">Grade-Level Collection Summary</div>
    <div class="meta">
        School Year: <strong>{{ $selectedYear?->name ?? 'N/A' }}</strong>
        &nbsp;|&nbsp; PTA Fee: <strong>₱{{ $fee ? number_format($fee->amount, 2) : 'N/A' }}</strong>
        &nbsp;|&nbsp; Generated: {{ $generatedAt }}
    </div>
</div>

@if($gradeSummary)
<table class="summary-grid" style="margin-bottom:14px;">
    <tr>
        <td>
            <span class="label">Total Expected</span>
            <span class="value">₱{{ number_format($totalExpected, 2) }}</span>
        </td>
        <td>
            <span class="label">Total Collected</span>
            <span class="value value-green">₱{{ number_format($totalCollected, 2) }}</span>
        </td>
        <td>
            <span class="label">Total Pending</span>
            <span class="value value-red">₱{{ number_format(max(0, $totalExpected - $totalCollected), 2) }}</span>
        </td>
        <td>
            <span class="label">Overall Collection Rate</span>
            <span class="value" style="color:#4f46e5;">{{ $totalExpected > 0 ? round(($totalCollected / $totalExpected) * 100) : 0 }}%</span>
        </td>
    </tr>
</table>

<table class="grades">
    <thead>
        <tr>
            <th>Grade Level</th>
            <th class="right">Students</th>
            <th class="right">Expected (₱)</th>
            <th class="right">Collected (₱)</th>
            <th class="right">Pending (₱)</th>
            <th>Collection Rate</th>
        </tr>
    </thead>
    <tbody>
        @foreach($gradeSummary as $g)
        <tr>
            <td><strong>{{ $g['grade'] }}</strong></td>
            <td class="right">{{ $g['students'] }}</td>
            <td class="right">₱{{ number_format($g['expected'], 2) }}</td>
            <td class="right" style="color:#15803d;font-weight:bold;">₱{{ number_format($g['collected'], 2) }}</td>
            <td class="right" style="color:{{ $g['pending'] > 0 ? '#b91c1c' : '#15803d' }};font-weight:bold;">₱{{ number_format($g['pending'], 2) }}</td>
            <td>
                <div class="bar-wrap">
                    <div class="bar-fill" style="width:{{ $g['pct'] }}%;"></div>
                </div>
                <span class="pct-label">{{ $g['pct'] }}%</span>
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr class="totals-row">
            <td><strong>TOTAL</strong></td>
            <td class="right">{{ array_sum(array_column($gradeSummary, 'students')) }}</td>
            <td class="right">₱{{ number_format($totalExpected, 2) }}</td>
            <td class="right">₱{{ number_format($totalCollected, 2) }}</td>
            <td class="right">₱{{ number_format(max(0, $totalExpected - $totalCollected), 2) }}</td>
            <td>{{ $totalExpected > 0 ? round(($totalCollected / $totalExpected) * 100) : 0 }}%</td>
        </tr>
    </tfoot>
</table>
@else
<p style="text-align:center;color:#64748b;padding:30px;">No data available for the selected school year.</p>
@endif

<div class="footer">
    {{ $schoolName }} &bull; PTA Fee Management System &bull; Printed {{ $generatedAt }}
</div>
</body>
</html>
