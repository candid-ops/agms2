@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

{{-- ═══ STAT CARDS ═══ --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card" style="background:linear-gradient(135deg,#002233,#00ffe7);box-shadow:0 6px 28px rgba(0,255,231,0.4)">
            <i class="bi bi-people stat-ico"></i>
            <div class="stat-val">{{ $stats['total_customers'] }}</div>
            <div class="stat-lbl">Customers</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card" style="background:linear-gradient(135deg,#1a004a,#a855f7);box-shadow:0 6px 28px rgba(168,85,247,0.45)">
            <i class="bi bi-car-front stat-ico"></i>
            <div class="stat-val">{{ $stats['total_vehicles'] }}</div>
            <div class="stat-lbl">Vehicles</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card" style="background:linear-gradient(135deg,#3a0050,#f0abfc);box-shadow:0 6px 28px rgba(240,171,252,0.45)">
            <i class="bi bi-wrench stat-ico"></i>
            <div class="stat-val">{{ $stats['active_services'] }}</div>
            <div class="stat-lbl">Active</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card" style="background:linear-gradient(135deg,#003320,#4ade80);box-shadow:0 6px 28px rgba(74,222,128,0.4)">
            <i class="bi bi-check2-circle stat-ico"></i>
            <div class="stat-val">{{ $stats['completed_today'] }}</div>
            <div class="stat-lbl">Done Today</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card" style="background:linear-gradient(135deg,#1a1200,#facc15);box-shadow:0 6px 28px rgba(250,204,21,0.4)">
            <i class="bi bi-cash stat-ico"></i>
            <div class="stat-val">{{ number_format($stats['revenue_today'], 0) }}</div>
            <div class="stat-lbl">Today (KES)</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card" style="background:linear-gradient(135deg,#001830,#38bdf8);box-shadow:0 6px 28px rgba(56,189,248,0.4)">
            <i class="bi bi-graph-up stat-ico"></i>
            <div class="stat-val">{{ number_format($stats['revenue_month'], 0) }}</div>
            <div class="stat-lbl">Month (KES)</div>
        </div>
    </div>
</div>

{{-- ═══ MAIN ROW ═══ --}}
<div class="row g-3">
    {{-- Recent Services --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="bi bi-clock-history me-2" style="color:var(--bio1)"></i>
                    Recent Services
                </span>
                <a href="{{ route('services.index') }}" class="btn btn-sm btn-accent px-3">
                    View All
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Vehicle</th>
                                <th>Customer</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentServices as $s)
                            <tr onclick="location.href='{{ route('services.show',$s->id) }}'"
                                style="cursor:pointer">
                                <td class="text-muted small">{{ $s->id }}</td>
                                <td><strong>{{ $s->vehicle->registration_number }}</strong></td>
                                <td>{{ $s->vehicle->customer->name ?? '—' }}</td>
                                <td>
                                    <span class="badge bg-{{ $s->service_type==='Full'?'primary':'secondary' }}">
                                        {{ $s->service_type }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $s->status_color }}">{{ $s->status }}</span>
                                </td>
                                <td class="text-muted small">{{ $s->created_at->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No services yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Right column --}}
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-hourglass-split me-2" style="color:var(--bio5)"></i>
                Pending Services
            </div>
            <ul class="list-group list-group-flush">
                @forelse($pendingServices as $s)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold small" style="color:#fff">{{ $s->vehicle->registration_number }}</div>
                        <div class="text-muted" style="font-size:.78rem">{{ $s->vehicle->customer->name ?? '—' }}</div>
                    </div>
                    <a href="{{ route('services.show',$s) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </li>
                @empty
                <li class="list-group-item text-center text-muted py-3">
                    All clear ✦
                </li>
                @endforelse
            </ul>
        </div>

        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3" style="color:var(--bio1);font-family:'Share Tech Mono',monospace;font-size:.78rem;letter-spacing:.15em">
                    ◈ QUICK ACTIONS
                </h6>
                <div class="d-grid gap-2">
                    <a href="{{ route('customers.create') }}"
                        class="btn btn-outline-secondary btn-sm text-start">
                        <i class="bi bi-person-plus me-2"></i>New Customer
                    </a>
                    <a href="{{ route('vehicles.create') }}"
                        class="btn btn-outline-secondary btn-sm text-start">
                        <i class="bi bi-car-front me-2"></i>Register Vehicle
                    </a>
                    <a href="{{ route('services.create') }}"
                        class="btn btn-accent btn-sm text-start">
                        <i class="bi bi-wrench me-2"></i>New Service Entry
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection