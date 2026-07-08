<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size:11px; color:#1e293b; margin:0; padding:40px; }
    .header { text-align:center; border-bottom:3px double #1e3a5f; padding-bottom:14px; margin-bottom:20px; }
    .school-name { font-size:16px; font-weight:bold; color:#1e3a5f; text-transform:uppercase; }
    .cert-title { font-size:18px; font-weight:bold; color:#0f172a; margin:10px 0 4px; text-transform:uppercase; letter-spacing:0.08em; }
    .cert-sub { font-size:11px; color:#64748b; }
    .cert-no { text-align:right; font-size:10px; margin-bottom:14px; }
    p { line-height:1.9; margin-bottom:12px; text-align:justify; }
    .highlight { font-size:14px; font-weight:bold; color:#1d4ed8; }
    .sig-block { margin-top:40px; display:flex; justify-content:space-between; }
    .sig-line { text-align:center; }
    .sig-line div.line { border-top:1px solid #1e293b; width:200px; margin:30px auto 0; padding-top:4px; font-size:9px; }
    .footer { text-align:center; margin-top:30px; font-size:8px; color:#94a3b8; border-top:1px solid #e2e8f0; padding-top:10px; }
    .seal { text-align:center; margin-top:20px; font-size:40px; opacity:.15; }
</style>
</head>
<body>
<div class="header">
    <div class="school-name">{{ $schoolName }}</div>
    <div class="cert-title">Certification of Payment</div>
    <div class="cert-sub">PTA Membership Fee — School Year {{ $payment->student?->schoolYear?->name }}</div>
</div>

<div class="cert-no">
    <strong>OR No.:</strong> {{ $payment->or_number }} &nbsp;|&nbsp;
    <strong>Date:</strong> {{ $payment->date_paid->format('F d, Y') }}
</div>

<p><strong>TO WHOM IT MAY CONCERN:</strong></p>

<p>
    This is to certify that
    <span class="highlight">{{ $payment->student?->full_name }}</span>,
    a pupil of
    <strong>{{ $payment->student?->grade_label }}, Section {{ $payment->student?->section?->name }}</strong>
    under the advisory of
    <strong>{{ $payment->student?->section?->adviser_name }}</strong>,
    has made a PTA fee payment with the following details:
</p>

<table style="width:100%;border-collapse:collapse;margin:14px 0;">
    <tr style="background:#f8fafc;">
        <td style="padding:7px 12px;border:1px solid #e2e8f0;"><strong>PTA Fee Description</strong></td>
        <td style="padding:7px 12px;border:1px solid #e2e8f0;">{{ $payment->ptaFee?->description }}</td>
    </tr>
    <tr>
        <td style="padding:7px 12px;border:1px solid #e2e8f0;"><strong>Amount Paid</strong></td>
        <td style="padding:7px 12px;border:1px solid #e2e8f0;color:#15803d;font-weight:bold;">
            ₱{{ number_format($payment->amount_paid, 2) }}
        </td>
    </tr>
    <tr style="background:#f8fafc;">
        <td style="padding:7px 12px;border:1px solid #e2e8f0;"><strong>Remaining Balance</strong></td>
        <td style="padding:7px 12px;border:1px solid #e2e8f0;{{ $payment->balance > 0 ? 'color:#dc2626;' : 'color:#15803d;' }}font-weight:bold;">
            ₱{{ number_format($payment->balance, 2) }}
        </td>
    </tr>
    <tr>
        <td style="padding:7px 12px;border:1px solid #e2e8f0;"><strong>Payment Status</strong></td>
        <td style="padding:7px 12px;border:1px solid #e2e8f0;font-weight:bold;">{{ $payment->payment_status }}</td>
    </tr>
</table>

<p>
    This certification is issued upon the request of the parent/guardian for whatever legal purpose it may serve.
</p>

<div class="seal">🏫</div>

<div style="display:table;width:100%;margin-top:30px;">
    <div style="display:table-cell;text-align:center;width:50%;">
        <div style="border-top:1px solid #1e293b;width:200px;margin:30px auto 0;padding-top:4px;font-size:9px;">
            {{ $payment->received_by }}<br>PTA Treasurer
        </div>
    </div>
    <div style="display:table-cell;text-align:center;width:50%;">
        <div style="border-top:1px solid #1e293b;width:200px;margin:30px auto 0;padding-top:4px;font-size:9px;">
            School Principal
        </div>
    </div>
</div>

<div class="footer">
    {{ $schoolName }} · PTA Fee Monitoring System · Printed {{ now()->format('F d, Y g:i A') }}
</div>
</body>
</html>
