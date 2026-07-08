<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size:11px; color:#1e293b; margin:0; padding:20px; }
    .header { text-align:center; border-bottom:2px solid #1e3a5f; padding-bottom:12px; margin-bottom:16px; }
    .school-name { font-size:15px; font-weight:bold; color:#1e3a5f; text-transform:uppercase; }
    .doc-title { font-size:12px; color:#3b82f6; font-weight:bold; letter-spacing:0.05em; margin-top:4px; }
    .or-box { background:#eff6ff; border:1px solid #bfdbfe; border-radius:6px; padding:10px 14px; margin-bottom:14px; }
    .or-number { font-size:18px; font-weight:bold; color:#1d4ed8; }
    .label { font-size:9px; color:#64748b; text-transform:uppercase; letter-spacing:0.04em; }
    .value { font-weight:bold; }
    table.info { width:100%; border-collapse:collapse; margin-bottom:12px; }
    table.info td { padding:4px 6px; }
    table.amounts { width:100%; border-collapse:collapse; margin-bottom:14px; }
    table.amounts th { background:#1e3a5f; color:white; padding:6px 10px; text-align:left; font-size:10px; }
    table.amounts td { padding:6px 10px; border-bottom:1px solid #e2e8f0; }
    .status-paid    { background:#dcfce7; color:#15803d; padding:3px 10px; border-radius:4px; font-weight:bold; }
    .status-partial { background:#fef9c3; color:#854d0e; padding:3px 10px; border-radius:4px; font-weight:bold; }
    .status-unpaid  { background:#fee2e2; color:#b91c1c; padding:3px 10px; border-radius:4px; font-weight:bold; }
    .footer { text-align:center; margin-top:20px; font-size:9px; color:#94a3b8; border-top:1px solid #e2e8f0; padding-top:10px; }
    .sig-line { border-top:1px solid #1e293b; width:160px; margin:30px auto 0; text-align:center; padding-top:4px; font-size:9px; }
</style>
</head>
<body>
<div class="header">
    <div class="school-name">{{ $schoolName }}</div>
    <div class="doc-title">Official Receipt — PTA Fee</div>
</div>

<div class="or-box">
    <div class="label">OR Number</div>
    <div class="or-number">{{ $payment->or_number }}</div>
    <div class="label" style="margin-top:4px;">Date</div>
    <div class="value">{{ $payment->date_paid->format('F d, Y') }}</div>
</div>

<table class="info">
    <tr>
        <td width="25%"><span class="label">Received From</span></td>
        <td><strong>{{ $payment->student?->full_name }}</strong></td>
    </tr>
    <tr>
        <td><span class="label">Grade / Section</span></td>
        <td>{{ $payment->student?->grade_label }} — Section {{ $payment->student?->section?->name }}</td>
    </tr>
    <tr>
        <td><span class="label">School Year</span></td>
        <td>{{ $payment->student?->schoolYear?->name }}</td>
    </tr>
</table>

<table class="amounts">
    <tr>
        <th>Description</th>
        <th style="text-align:right;">Amount</th>
    </tr>
    <tr>
        <td>{{ $payment->ptaFee?->description ?? 'PTA Fee' }}</td>
        <td style="text-align:right;"><strong>₱{{ number_format($payment->amount_paid, 2) }}</strong></td>
    </tr>
    <tr>
        <td>Balance Remaining</td>
        <td style="text-align:right;color:{{ $payment->balance > 0 ? '#b91c1c' : '#15803d' }};">
            ₱{{ number_format($payment->balance, 2) }}
        </td>
    </tr>
    <tr>
        <td>Status</td>
        <td style="text-align:right;">
            <span class="status-{{ strtolower($payment->payment_status) }}">
                {{ $payment->payment_status }}
            </span>
        </td>
    </tr>
</table>

@if($payment->remarks)
<div style="font-size:9px;color:#64748b;margin-bottom:12px;">
    <strong>Remarks:</strong> {{ $payment->remarks }}
</div>
@endif

<div class="sig-line">{{ $payment->received_by }}<br>Received By</div>

<div class="footer">
    {{ $schoolName }} · PTA Fee Monitoring System · Printed {{ now()->format('M d, Y g:i A') }}
</div>
</body>
</html>
