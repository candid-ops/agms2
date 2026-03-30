@extends('layouts.app')
@section('title', 'Payments')

@section('content')

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 style="font-family:'Pirata One',cursive;color:var(--gold,#f5c842);margin:0">
            ⚓ Payment Ledger
        </h4>
        <div style="font-family:'Special Elite',cursive;font-size:.72rem;
                    letter-spacing:.14em;color:var(--muted,#c4a46a);text-transform:uppercase">
            All transactions across the fleet
        </div>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-3">
                <div style="font-family:'Special Elite',cursive;font-size:.65rem;
                            letter-spacing:.14em;color:var(--muted,#c4a46a);text-transform:uppercase">
                    Total Collected
                </div>
                <div style="font-family:'Pirata One',cursive;font-size:1.3rem;
                            color:var(--gold,#f5c842);margin-top:.3rem">
                    KES {{ number_format($totals['paid'], 2) }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-3">
                <div style="font-family:'Special Elite',cursive;font-size:.65rem;
                            letter-spacing:.14em;color:var(--muted,#c4a46a);text-transform:uppercase">
                    Pending
                </div>
                <div style="font-family:'Pirata One',cursive;font-size:1.3rem;
                            color:#f59e0b;margin-top:.3rem">
                    KES {{ number_format($totals['pending'], 2) }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-3">
                <div style="font-family:'Special Elite',cursive;font-size:.65rem;
                            letter-spacing:.14em;color:var(--muted,#c4a46a);text-transform:uppercase">
                    Cash Paid
                </div>
                <div style="font-family:'Pirata One',cursive;font-size:1.3rem;
                            color:#4ade80;margin-top:.3rem">
                    KES {{ number_format($totals['cash'], 2) }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-3">
                <div style="font-family:'Special Elite',cursive;font-size:.65rem;
                            letter-spacing:.14em;color:var(--muted,#c4a46a);text-transform:uppercase">
                    M-Pesa Paid
                </div>
                <div style="font-family:'Pirata One',cursive;font-size:1.3rem;
                            color:#00e676;margin-top:.3rem">
                    KES {{ number_format($totals['mpesa'], 2) }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('payments.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search receipt, phone, code…"
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="method" class="form-select form-select-sm">
                    <option value="">All Methods</option>
                    <option value="Cash"   {{ request('method')==='Cash'   ? 'selected' : '' }}>Cash</option>
                    <option value="M-Pesa" {{ request('method')==='M-Pesa' ? 'selected' : '' }}>M-Pesa</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['Unpaid','Pending','Partial','Paid','Failed','Cancelled'] as $s)
                        <option value="{{ $s }}" {{ request('status')===$s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-accent btn-sm flex-fill">
                    <i class="bi bi-search"></i>
                </button>
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary btn-sm flex-fill">
                    <i class="bi bi-x"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Payments Table --}}
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th>Service</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Receipt / Code</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                    <tr>
                        <td class="text-muted small">{{ $payment->id }}</td>
                        <td class="small">
                            {{ $payment->payment_date
                                ? $payment->payment_date->format('d M Y')
                                : '—' }}
                        </td>
                        <td>
                            {{ $payment->service->vehicle->customer->name ?? '—' }}
                        </td>
                        <td class="small">
                            {{ $payment->service->vehicle->registration_number ?? '—' }}
                        </td>
                        <td class="small">
                            <a href="{{ route('services.show', $payment->service) }}">
                                #{{ $payment->service_id }}
                                — {{ $payment->service->service_type ?? '' }}
                            </a>
                        </td>
                        <td>
                            @if($payment->payment_method === 'M-Pesa')
                                <span style="background:rgba(0,158,76,0.15);color:#00e676;
                                            border:1px solid rgba(0,200,83,0.3);
                                            border-radius:6px;padding:.15rem .55rem;
                                            font-family:'Special Elite',cursive;font-size:.75rem">
                                    📱 M-Pesa
                                </span>
                            @else
                                <span style="background:rgba(245,200,66,0.1);color:var(--gold,#f5c842);
                                            border:1px solid rgba(245,200,66,0.25);
                                            border-radius:6px;padding:.15rem .55rem;
                                            font-family:'Special Elite',cursive;font-size:.75rem">
                                    💵 Cash
                                </span>
                            @endif
                        </td>
                        <td class="fw-bold">
                            KES {{ number_format($payment->amount, 2) }}
                        </td>
                        <td class="small text-muted">
                            @if($payment->mpesa_receipt_number)
                                <span style="font-family:monospace;color:#00e676">
                                    {{ $payment->mpesa_receipt_number }}
                                </span>
                            @elseif($payment->mpesa_transaction_code)
                                <span style="font-family:monospace">
                                    {{ $payment->mpesa_transaction_code }}
                                </span>
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $payment->status_color }}">
                                {{ $payment->status }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('services.show', $payment->service) }}"
                                   class="btn btn-outline-secondary btn-sm"
                                   title="View Service">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('payments.receipt', $payment) }}"
                                   class="btn btn-outline-secondary btn-sm"
                                   title="View Receipt"
                                   target="_blank">
                                    <i class="bi bi-receipt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5">
                            <div style="font-family:'Pirata One',cursive;
                                        color:var(--muted,#c4a46a);font-size:1.1rem">
                                ⚓ No payments found
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Pagination --}}
@if($payments->hasPages())
<div class="d-flex justify-content-center mt-3">
    {{ $payments->links() }}
</div>
@endif

@endsection