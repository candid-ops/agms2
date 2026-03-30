<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Receipt #{{ $payment->id }} — AGMS</title>
<link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Special+Elite&family=Crimson+Text:wght@400;600;700&display=swap" rel="stylesheet">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    background: #f5f0e8;
    font-family: 'Crimson Text', Georgia, serif;
    color: #1a0800;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 2rem 1rem;
}

/* ── Action Bar (hidden on print) ── */
.action-bar {
    width: 100%; max-width: 720px;
    display: flex; gap: .75rem; justify-content: flex-end;
    margin-bottom: 1.2rem;
}
.btn-print {
    background: #1a0800; color: #f5c842;
    border: 2px solid #f5c842; border-radius: 8px;
    padding: .55rem 1.4rem;
    font-family: 'Special Elite', cursive;
    font-size: .85rem; letter-spacing: .1em;
    cursor: pointer; transition: all .2s;
    text-decoration: none; display: inline-flex; align-items: center; gap: .5rem;
}
.btn-print:hover { background: #f5c842; color: #1a0800; }
.btn-back {
    background: transparent; color: #5c3a10;
    border: 2px solid #c4a46a; border-radius: 8px;
    padding: .55rem 1.4rem;
    font-family: 'Special Elite', cursive;
    font-size: .85rem; letter-spacing: .1em;
    cursor: pointer; transition: all .2s;
    text-decoration: none; display: inline-flex; align-items: center; gap: .5rem;
}
.btn-back:hover { background: #c4a46a; color: #fff; }

/* ── Receipt Paper ── */
.receipt {
    width: 100%; max-width: 720px;
    background: #fffdf5;
    border: 2px solid #c4a46a;
    border-radius: 4px;
    box-shadow: 0 8px 40px rgba(0,0,0,0.18), inset 0 0 0 6px rgba(196,164,106,0.1);
    position: relative;
    overflow: hidden;
}

/* Torn edge top */
.receipt::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0;
    height: 8px;
    background: repeating-linear-gradient(
        90deg,
        #fffdf5 0px, #fffdf5 12px,
        transparent 12px, transparent 16px
    );
    z-index: 2;
}

/* Watermark */
.receipt::after {
    content: '☠';
    position: absolute;
    font-size: 28rem;
    color: rgba(196,164,106,0.06);
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    font-family: 'Pirata One', cursive;
    pointer-events: none; z-index: 0;
}

/* ── Header ── */
.receipt-header {
    background: #1a0800;
    padding: 2rem 2.5rem 1.5rem;
    text-align: center;
    position: relative; z-index: 1;
    border-bottom: 4px solid #f5c842;
}
.garage-name {
    font-family: 'Pirata One', cursive;
    font-size: 2.8rem; color: #f5c842;
    letter-spacing: .1em;
    text-shadow: 0 0 30px rgba(245,200,66,0.5);
}
.garage-tagline {
    font-family: 'Special Elite', cursive;
    font-size: .7rem; letter-spacing: .3em;
    color: #c4a46a; text-transform: uppercase;
    margin-top: .3rem;
}
.receipt-title {
    font-family: 'Special Elite', cursive;
    font-size: .65rem; letter-spacing: .35em;
    color: rgba(196,164,106,0.7); text-transform: uppercase;
    margin-top: 1rem;
}
.receipt-number {
    font-family: 'Pirata One', cursive;
    font-size: 1.6rem; color: #fff;
    letter-spacing: .08em; margin-top: .2rem;
}

/* Gold divider */
.gold-divider {
    height: 2px;
    background: linear-gradient(90deg, transparent, #f5c842, #e8a020, #f5c842, transparent);
    margin: 0;
}

/* ── Body ── */
.receipt-body { padding: 1.8rem 2.5rem; position: relative; z-index: 1; }

.section-title {
    font-family: 'Special Elite', cursive;
    font-size: .62rem; letter-spacing: .3em;
    color: #8B6914; text-transform: uppercase;
    border-bottom: 1px dashed #c4a46a;
    padding-bottom: .4rem; margin-bottom: 1rem;
    display: flex; align-items: center; gap: .6rem;
}

/* ── Info Grid ── */
.info-grid {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: .6rem 2rem; margin-bottom: 1.5rem;
}
.info-item { }
.info-label {
    font-family: 'Special Elite', cursive;
    font-size: .6rem; letter-spacing: .18em;
    color: #8B6914; text-transform: uppercase;
}
.info-value {
    font-size: 1rem; color: #1a0800; font-weight: 600;
    margin-top: .1rem;
}

/* ── Items Table ── */
.items-table {
    width: 100%; border-collapse: collapse;
    margin-bottom: 1.5rem; font-size: .95rem;
}
.items-table thead th {
    font-family: 'Special Elite', cursive;
    font-size: .58rem; letter-spacing: .2em;
    text-transform: uppercase; color: #8B6914;
    border-bottom: 1px solid #c4a46a;
    padding: .5rem .6rem; text-align: left;
    background: rgba(196,164,106,0.08);
}
.items-table thead th:last-child { text-align: right; }
.items-table tbody td {
    padding: .55rem .6rem;
    border-bottom: 1px dashed rgba(196,164,106,0.3);
    color: #1a0800;
}
.items-table tbody td:last-child { text-align: right; font-weight: 600; }
.items-table tbody tr:last-child td { border-bottom: none; }
.items-table tfoot td {
    padding: .5rem .6rem;
    font-family: 'Special Elite', cursive;
    font-size: .85rem;
}
.items-table tfoot tr.subtotal td { border-top: 1px dashed #c4a46a; color: #5c3a10; }
.items-table tfoot tr.total td {
    border-top: 2px solid #f5c842;
    font-size: 1rem; font-weight: 700; color: #1a0800;
}
.items-table tfoot td:last-child { text-align: right; }

/* ── Payment Badge ── */
.payment-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: .7rem .9rem;
    border-radius: 8px; margin-bottom: .5rem;
    border: 1px solid rgba(196,164,106,0.3);
}
.payment-row.paid { background: rgba(39,174,96,0.08); border-color: rgba(39,174,96,0.3); }
.payment-row.pending { background: rgba(243,156,18,0.08); border-color: rgba(243,156,18,0.3); }
.payment-method-badge {
    display: inline-flex; align-items: center; gap: .4rem;
    font-family: 'Special Elite', cursive;
    font-size: .75rem; letter-spacing: .08em;
}
.mpesa-badge { color: #009E4C; }
.cash-badge  { color: #8B6914; }
.payment-amount { font-family: 'Pirata One', cursive; font-size: 1.2rem; color: #1a0800; }
.payment-status {
    font-family: 'Special Elite', cursive; font-size: .65rem;
    letter-spacing: .12em; text-transform: uppercase;
    padding: .2rem .6rem; border-radius: 4px;
}
.status-paid      { background: #d4edda; color: #155724; }
.status-pending   { background: #fff3cd; color: #856404; }
.status-failed    { background: #f8d7da; color: #721c24; }
.status-cancelled { background: #e2e3e5; color: #383d41; }

/* ── Receipt Number (M-Pesa) ── */
.mpesa-receipt-box {
    background: rgba(0,158,76,0.06);
    border: 1px solid rgba(0,158,76,0.25);
    border-radius: 8px; padding: .8rem 1rem;
    margin-top: .75rem; display: flex;
    align-items: center; justify-content: space-between;
}
.mpesa-receipt-label {
    font-family: 'Special Elite', cursive;
    font-size: .6rem; letter-spacing: .2em;
    color: #009E4C; text-transform: uppercase;
}
.mpesa-receipt-code {
    font-family: monospace; font-size: 1.1rem;
    color: #006d2c; font-weight: 700; letter-spacing: .1em;
}

/* ── Balance Box ── */
.balance-box {
    background: #1a0800; border-radius: 10px;
    padding: 1rem 1.2rem; margin-top: 1rem;
    display: flex; justify-content: space-between; align-items: center;
}
.balance-label {
    font-family: 'Special Elite', cursive;
    font-size: .65rem; letter-spacing: .2em;
    color: #c4a46a; text-transform: uppercase;
}
.balance-amount {
    font-family: 'Pirata One', cursive;
    font-size: 1.8rem;
}
.balance-zero { color: #4ade80; }
.balance-due  { color: #f87171; }

/* ── Footer ── */
.receipt-footer {
    border-top: 2px dashed #c4a46a;
    padding: 1.2rem 2.5rem;
    text-align: center; position: relative; z-index: 1;
    background: rgba(196,164,106,0.05);
}
.footer-text {
    font-family: 'Special Elite', cursive;
    font-size: .65rem; letter-spacing: .16em;
    color: #8B6914; text-transform: uppercase; line-height: 1.8;
}
.footer-skull {
    font-size: 1.4rem; margin: .4rem 0;
    color: #c4a46a;
}

/* ── Print styles ── */
@media print {
    body { background: #fff; padding: 0; }
    .action-bar { display: none !important; }
    .receipt {
        box-shadow: none; border: 1px solid #ccc;
        max-width: 100%;
    }
}
</style>
</head>
<body>

{{-- Action Bar --}}
<div class="action-bar">
    <a href="{{ url()->previous() }}" class="btn-back">← Back</a>
    <button class="btn-print" onclick="window.print()">🖨 Print Receipt</button>
</div>

{{-- Receipt --}}
<div class="receipt">

    {{-- Header --}}
    <div class="receipt-header">
        <div class="garage-name">☠ AGMS ☠</div>
        <div class="garage-tagline">⚓ Auto Garage Management System · The Black Pearl</div>
        <div class="receipt-title">Official Service Receipt</div>
        <div class="receipt-number">#{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</div>
    </div>
    <div class="gold-divider"></div>

    <div class="receipt-body">

        {{-- Customer & Vehicle Info --}}
        <div class="section-title">⚓ Customer & Vehicle</div>
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Customer Name</div>
                <div class="info-value">{{ $payment->service->vehicle->customer->name ?? '—' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Phone</div>
                <div class="info-value">{{ $payment->service->vehicle->customer->phone ?? '—' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Vehicle</div>
                <div class="info-value">{{ $payment->service->vehicle->full_name ?? '—' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Registration</div>
                <div class="info-value">{{ $payment->service->vehicle->registration_number ?? '—' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Service Type</div>
                <div class="info-value">{{ $payment->service->service_type ?? '—' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Service Date</div>
                <div class="info-value">{{ $payment->payment_date?->format('d M Y') ?? now()->format('d M Y') }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Mileage</div>
                <div class="info-value">{{ number_format($payment->service->current_mileage ?? 0) }} km</div>
            </div>
            <div class="info-item">
                <div class="info-label">Next Service</div>
                <div class="info-value">
                    {{ $payment->service->next_service_date?->format('d M Y') ?? '—' }}
                </div>
            </div>
        </div>

        {{-- Parts Used --}}
        @if($payment->service->parts->count())
        <div class="section-title">🔧 Parts Used</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Part Name</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payment->service->parts as $part)
                <tr>
                    <td>{{ $part->name }}</td>
                    <td>{{ $part->quantity }}</td>
                    <td>KES {{ number_format($part->unit_price, 2) }}</td>
                    <td>KES {{ number_format($part->total_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="subtotal">
                    <td colspan="3">Parts Subtotal</td>
                    <td>KES {{ number_format($payment->service->total_parts, 2) }}</td>
                </tr>
            </tfoot>
        </table>
        @endif

        {{-- Repairs Done --}}
        @if($payment->service->repairs->count())
        <div class="section-title">⚙ Repairs Done</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Labour Cost</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payment->service->repairs as $repair)
                <tr>
                    <td>{{ $repair->description }}</td>
                    <td>KES {{ number_format($repair->labour_cost, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="subtotal">
                    <td>Labour Subtotal</td>
                    <td>KES {{ number_format($payment->service->total_labour, 2) }}</td>
                </tr>
            </tfoot>
        </table>
        @endif

        {{-- Cost Summary --}}
        <div class="section-title">💰 Cost Summary</div>
        <table class="items-table">
            <tbody>
                <tr>
                    <td>Parts Total</td>
                    <td>KES {{ number_format($payment->service->total_parts, 2) }}</td>
                </tr>
                <tr>
                    <td>Labour Total</td>
                    <td>KES {{ number_format($payment->service->total_labour, 2) }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="total">
                    <td>Grand Total</td>
                    <td>KES {{ number_format($payment->service->total_cost, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        {{-- Payment Breakdown --}}
        <div class="section-title">📜 Payment Breakdown</div>
        @foreach($payment->service->payments as $p)
        <div class="payment-row {{ strtolower($p->status) === 'paid' ? 'paid' : 'pending' }}">
            <div>
                <div class="payment-method-badge {{ $p->payment_method === 'M-Pesa' ? 'mpesa-badge' : 'cash-badge' }}">
                    {{ $p->payment_method === 'M-Pesa' ? '📱' : '💵' }}
                    {{ $p->payment_method }}
                </div>
                <div style="font-size:.8rem;color:#5c3a10;margin-top:.2rem">
                    {{ $p->payment_date?->format('d M Y') ?? '—' }}
                </div>
            </div>
            <div style="text-align:center">
                <span class="payment-status status-{{ strtolower($p->status) }}">
                    {{ $p->status }}
                </span>
            </div>
            <div class="payment-amount">KES {{ number_format($p->amount, 2) }}</div>
        </div>

        {{-- M-Pesa Receipt Number --}}
        @if($p->mpesa_receipt_number)
        <div class="mpesa-receipt-box">
            <div>
                <div class="mpesa-receipt-label">M-Pesa Receipt Number</div>
                <div class="mpesa-receipt-code">{{ $p->mpesa_receipt_number }}</div>
            </div>
            <div style="font-size:1.8rem">📱</div>
        </div>
        @endif
        @endforeach

        {{-- Balance --}}
        <div class="balance-box">
            <div>
                <div class="balance-label">Total Paid</div>
                <div style="font-family:'Pirata One',cursive;font-size:1rem;color:#c4a46a">
                    KES {{ number_format($payment->service->total_paid, 2) }}
                </div>
            </div>
            <div style="text-align:right">
                <div class="balance-label">Balance Due</div>
                <div class="balance-amount {{ $payment->service->balance <= 0 ? 'balance-zero' : 'balance-due' }}">
                    KES {{ number_format(max($payment->service->balance, 0), 2) }}
                </div>
            </div>
        </div>

    </div>

    {{-- Footer --}}
    <div class="receipt-footer">
        <div class="footer-skull">☠ ⚓ ☠</div>
        <div class="footer-text">
            Thank ye for yer business, Captain!<br>
            May yer vessel sail smooth seas ahead.<br>
            AGMS · Auto Garage Management System
        </div>
        <div style="font-family:monospace;font-size:.65rem;color:#c4a46a;margin-top:.6rem">
            Generated: {{ now()->format('d M Y, H:i') }} · Receipt #{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}
        </div>
    </div>

</div>

</body>
</html>