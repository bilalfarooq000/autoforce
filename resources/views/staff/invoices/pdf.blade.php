<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    * { box-sizing: border-box; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; margin: 28px 34px; }
    h1 { font-size: 22px; margin: 0; color: #111827; letter-spacing: 0.5px; }
    .muted { color: #6b7280; }
    .small { font-size: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 4px; }
    th, td { padding: 8px 6px; text-align: left; }
    thead th { background: #111827; color: #ffffff; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; padding: 9px 6px; }
    thead th:first-child { border-radius: 4px 0 0 4px; }
    thead th:last-child { border-radius: 0 4px 4px 0; }
    tbody tr { border-bottom: 1px solid #e5e7eb; }
    tbody tr:nth-child(even) { background: #f9fafb; }
    .text-right { text-align: right; }
    .totals { width: 260px; float: right; margin-top: 14px; background: #f9fafb; border-radius: 8px; padding: 14px 16px; }
    .totals div { display: flex; justify-content: space-between; padding: 3px 0; }
    .totals .discount { color: #dc2626; }
    .totals .grand { font-weight: bold; border-top: 1px solid #d1d5db; margin-top: 4px; padding-top: 8px; font-size: 14px; color: #111827; }
    .totals .balance { font-weight: bold; }
    .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 3px solid #dc2626; padding-bottom: 16px; margin-bottom: 18px; }
    .logo { height: 46px; }
    .tagline { color: #9ca3af; letter-spacing: 1px; text-transform: uppercase; font-size: 9px; margin-top: 5px; }
    .panel { display: flex; justify-content: space-between; gap: 16px; margin-bottom: 18px; }
    .box { width: 32%; background: #f9fafb; border-left: 3px solid #dc2626; border-radius: 4px; padding: 10px 12px; }
    .box-title { font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; color: #9ca3af; font-weight: bold; margin-bottom: 5px; }
    .box strong { color: #111827; }
    .status-badge { display: inline-block; margin-top: 6px; padding: 3px 12px; border-radius: 10px; font-size: 10px; font-weight: bold; letter-spacing: 0.3px; }
    .status-paid { background: #d1fae5; color: #047857; }
    .status-partial { background: #fef3c7; color: #b45309; }
    .status-unpaid { background: #fee2e2; color: #b91c1c; }
    .footer { margin-top: 44px; padding-top: 12px; border-top: 1px solid #e5e7eb; font-size: 9px; color: #9ca3af; text-align: center; line-height: 1.6; }
    .footer a { color: #dc2626; text-decoration: none; }
    .watermark { color: #d1d5db; font-size: 10px; text-align: center; margin-top: 2px; letter-spacing: 2px; text-transform: uppercase; }
</style>
</head>
<body>
    <div class="header">
        <div>
            <img class="logo" src="{{ public_path('images/autoforce-logo-dark.png') }}">
            <div class="tagline">Vehicle Service Invoice</div>
        </div>
        <div style="text-align:right">
            <h1>{{ $invoice->invoice_number }}</h1>
            <div class="muted small">Invoice ID #{{ str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }}</div>
            <div class="muted small">Issued {{ $invoice->issued_at->format('d M Y') }}</div>
            <span class="status-badge status-{{ $invoice->status }}">{{ str($invoice->status)->headline() }}</span>
        </div>
    </div>

    <div class="panel">
        <div class="box">
            <div class="box-title">Billed To</div>
            <strong>{{ $invoice->customer->name }}</strong><br>
            <span class="muted">{{ $invoice->customer->phone ?? '—' }}</span>
            @unless (str_ends_with($invoice->customer->email, '@customer.autoforce.local'))
                <br><span class="muted">{{ $invoice->customer->email }}</span>
            @endunless
        </div>
        <div class="box">
            <div class="box-title">Vehicle Details</div>
            <strong>{{ $invoice->vehicle->registration_number }}</strong><br>
            <span class="muted">{{ $invoice->vehicle->make }} {{ $invoice->vehicle->model }} ({{ $invoice->vehicle->year ?? '—' }})</span><br>
            <span class="muted">Color: {{ $invoice->vehicle->color ?? '—' }} &nbsp;|&nbsp; Mileage: {{ number_format($invoice->vehicle->mileage) }} km</span><br>
            <span class="muted">Chassis: {{ $invoice->vehicle->chassis_number ?? '—' }}</span>
        </div>
        <div class="box">
            <div class="box-title">Serviced At</div>
            <strong>{{ $invoice->vehicle->branch->name ?? 'AutoForce PK' }}</strong><br>
            <span class="muted">{{ $invoice->vehicle->branch->city ?? '' }}</span><br>
            <span class="muted">{{ $invoice->vehicle->branch->address ?? '' }}</span><br>
            <span class="muted">{{ $invoice->vehicle->branch->phone ?? '' }}</span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Type</th>
                <th>Qty</th>
                <th class="text-right">Unit Price</th>
                <th>Warranty</th>
                <th class="text-right">Amount (PKR)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td>{{ str($item->type)->headline() }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ $item->warranty_months ? $item->warranty_months.' mo' : '—' }}</td>
                    <td class="text-right">{{ number_format($item->amount) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div><span>Subtotal</span><span>PKR {{ number_format($invoice->subtotal) }}</span></div>
        @if ($invoice->discount > 0)
            <div class="discount"><span>Discount</span><span>-PKR {{ number_format($invoice->discount) }}</span></div>
        @endif
        <div><span>Tax</span><span>PKR {{ number_format($invoice->tax) }}</span></div>
        <div class="grand"><span>Total</span><span>PKR {{ number_format($invoice->total) }}</span></div>
        <div style="color:#047857;"><span>Paid</span><span>PKR {{ number_format($invoice->amountPaid()) }}</span></div>
        <div class="balance" style="color: {{ $invoice->balanceDue() > 0 ? '#b91c1c' : '#047857' }};"><span>Balance Due</span><span>PKR {{ number_format($invoice->balanceDue()) }}</span></div>
    </div>

    <div style="clear:both;"></div>

    <div class="footer">
        <strong style="color:#6b7280;">AutoForce PK</strong> &middot; This is a system-generated invoice for the vehicle and job referenced above.<br>
        @if ($invoice->inspection)
            <a href="{{ $invoice->inspection->portalUrl() }}">View this job and invoice online →</a><br>
        @endif
        Thank you for choosing AutoForce PK.
    </div>
</body>
</html>
