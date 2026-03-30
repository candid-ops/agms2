@extends('layouts.app')
@section('title', 'Service #' . $service->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h5 class="mb-0 fw-bold">
            Service #{{ $service->id }}
            <span class="badge bg-{{ $service->status_color }} ms-2">{{ $service->status }}</span>
        </h5>
        <small class="text-muted">
            {{ $service->vehicle->registration_number }} ·
            {{ $service->vehicle->full_name }} ·
            {{ $service->vehicle->customer->name ?? '—' }}
        </small>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('services.edit',$service) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="{{ route('checklists.edit',$service) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-clipboard-check me-1"></i> Checklist
        </a>
        <a href="{{ route('services.parts.create',$service) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-box me-1"></i> Add Part
        </a>
        <a href="{{ route('services.repairs.create',$service) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-tools me-1"></i> Add Repair
        </a>
        <a href="{{ route('services.payments.create',$service) }}" class="btn btn-accent btn-sm">
            <i class="bi bi-cash me-1"></i> Add Payment
        </a>
        <a href="{{ route('mpesa.pay', $service) }}" class="btn btn-sm"
           style="background:linear-gradient(135deg,#005530,#00c853);color:#fff;border:none;
                  box-shadow:0 4px 16px rgba(0,200,83,0.4);border-radius:10px;font-weight:700;
                  letter-spacing:.04em;padding:.28rem .75rem">
            <i class="bi bi-phone me-1"></i> M-Pesa
        </a>
    </div>
</div>

{{-- Cost Summary --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="card text-center p-3">
            <div class="text-muted small">Parts Cost</div>
            <div class="fw-bold fs-5">KES {{ number_format($service->total_parts,2) }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center p-3">
            <div class="text-muted small">Labour Cost</div>
            <div class="fw-bold fs-5">KES {{ number_format($service->total_labour,2) }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center p-3">
            <div class="text-muted small">Total Bill</div>
            <div class="fw-bold fs-5" style="color:var(--bio1)">
                KES {{ number_format($service->total_cost,2) }}
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center p-3">
            <div class="text-muted small">Balance</div>
            <div class="fw-bold fs-5 {{ $service->balance > 0 ? 'text-danger' : 'text-success' }}">
                KES {{ number_format($service->balance,2) }}
            </div>
            <span class="badge bg-{{
                $service->balance > 0
                    ? ($service->total_paid > 0 ? 'warning' : 'danger')
                    : 'success' }} mt-1">
                {{ $service->payment_status }}
            </span>
        </div>
    </div>
</div>

<div class="row g-3">

    {{-- Service Info --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header py-3">
                <i class="bi bi-info-circle me-2"></i>Service Details
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th class="text-muted w-50">Type</th>
                        <td>{{ $service->service_type }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Mileage In</th>
                        <td>{{ number_format($service->current_mileage) }} km</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Next Mileage</th>
                        <td>{{ $service->next_service_mileage
                            ? number_format($service->next_service_mileage).' km' : '–' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Next Date</th>
                        <td>{{ $service->next_service_date
                            ? $service->next_service_date->format('d M Y') : '–' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Driver</th>
                        <td>{{ $service->driver_name ?? '–' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Driver Phone</th>
                        <td>{{ $service->driver_phone ?? '–' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Checklist --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clipboard-check me-2"></i>Inspection Checklist</span>
                <a href="{{ route('checklists.edit',$service) }}"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-pencil"></i>
                </a>
            </div>
            <div class="card-body">
                @if($service->checklist)
                    @foreach(\App\Models\ServiceChecklist::checklistItems() as $group => $items)
                    <div class="mb-2">
                        <div class="text-muted small fw-semibold mb-1">{{ $group }}</div>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($items as $item)
                                <span class="badge bg-{{ $service->checklist->$item
                                    ? 'success' : 'secondary' }}">
                                    {{ ucwords(str_replace('_',' ',$item)) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center text-muted py-3">
                        <i class="bi bi-clipboard2 fs-3 d-block mb-2"></i>
                        No checklist completed yet.
                        <br>
                        <a href="{{ route('checklists.edit',$service) }}"
                           class="btn btn-sm btn-accent mt-2">Fill Checklist</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Parts --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-box me-2"></i>Parts Replaced</span>
                <a href="{{ route('services.parts.create',$service) }}"
                   class="btn btn-sm btn-accent">
                    <i class="bi bi-plus me-1"></i> Add Part
                </a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Part Name</th>
                            <th>Part #</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($service->parts as $p)
                        <tr>
                            <td>{{ $p->part_name }}</td>
                            <td class="text-muted small">{{ $p->part_number ?? '–' }}</td>
                            <td>{{ $p->quantity }}</td>
                            <td>{{ number_format($p->unit_price,2) }}</td>
                            <td><strong>{{ number_format($p->total_price,2) }}</strong></td>
                            <td>
                                <a href="{{ route('parts.edit',[$service,$p]) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('parts.destroy',[$service,$p]) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Remove part?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">No parts added.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($service->parts->count())
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Parts Total</th>
                            <th>KES {{ number_format($service->total_parts,2) }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    {{-- Repairs --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-tools me-2"></i>Repairs / Diagnostics</span>
                <a href="{{ route('services.repairs.create',$service) }}"
                   class="btn btn-sm btn-accent">
                    <i class="bi bi-plus me-1"></i> Add Repair
                </a>
            </div>
            <div class="card-body p-0">
                @forelse($service->repairs as $r)
                <div class="p-3 border-bottom" style="border-color:var(--border) !important">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <span class="badge bg-{{ $r->status_color }} me-2">{{ $r->status }}</span>
                            @if($r->technician)
                                <span class="text-muted small">{{ $r->technician }}</span>
                            @endif
                            <div class="mt-2"><strong>Diagnosis:</strong> {{ $r->diagnosis }}</div>
                            <div><strong>Action:</strong> {{ $r->repair_action }}</div>
                            <div class="mt-1 fw-semibold">
                                Labour: KES {{ number_format($r->labour_cost,2) }}
                            </div>
                        </div>
                        <div class="d-flex gap-1 ms-2">
                            <a href="{{ route('repairs.edit',[$service,$r]) }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('repairs.destroy',[$service,$r]) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete repair?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-4 text-center text-muted">No repairs recorded.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Payments --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cash-stack me-2"></i>Payments</span>
                <div class="d-flex gap-2">
                    <a href="{{ route('mpesa.pay', $service) }}" class="btn btn-sm"
                       style="background:linear-gradient(135deg,#005530,#00c853);color:#fff;
                              border:none;border-radius:8px;font-weight:700;
                              box-shadow:0 4px 14px rgba(0,200,83,0.35)">
                        <i class="bi bi-phone me-1"></i> M-Pesa
                    </a>
                    <a href="{{ route('services.payments.create',$service) }}"
                       class="btn btn-sm btn-accent">
                        <i class="bi bi-plus me-1"></i> Record Payment
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Method</th>
                            <th>Amount</th>
                            <th>M-Pesa Code</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($service->payments as $pay)
                        <tr>
                            <td>{{ $pay->payment_date->format('d M Y') }}</td>
                            <td>
                                @if(strtolower($pay->payment_method) === 'mpesa' || $pay->payment_method === 'M-Pesa')
                                    <span class="badge"
                                          style="background:linear-gradient(135deg,#005530,#00c853);
                                                 box-shadow:0 0 8px rgba(0,200,83,0.4)">
                                        <i class="bi bi-phone me-1"></i>M-Pesa
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        <i class="bi bi-cash me-1"></i>Cash
                                    </span>
                                @endif
                            </td>
                            <td><strong>KES {{ number_format($pay->amount,2) }}</strong></td>
                            <td class="text-muted small font-monospace">
                                {{ $pay->mpesa_receipt ?? $pay->mpesa_transaction_code ?? '–' }}
                            </td>
                            <td>
                                @php
                                    $sc = match(strtolower($pay->status ?? 'completed')) {
                                        'completed' => 'success',
                                        'pending'   => 'warning',
                                        'failed'    => 'danger',
                                        default     => 'secondary',
                                    };
                                @endphp
                                <span class="badge bg-{{ $sc }}">
                                    {{ ucfirst($pay->status ?? 'Completed') }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('payments.edit',[$service,$pay]) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('payments.destroy',[$service,$pay]) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Remove payment?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-cash-stack d-block fs-3 mb-2 opacity-25"></i>
                                No payments recorded yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($service->payments->count())
                    <tfoot>
                        <tr>
                            <th colspan="2" class="text-end">Total Paid</th>
                            <th>KES {{ number_format($service->total_paid,2) }}</th>
                            <th colspan="3"></th>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

</div>
@endsection