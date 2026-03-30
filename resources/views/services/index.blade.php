@extends('layouts.app')
@section('title', 'Services')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0 fw-semibold"><i class="bi bi-wrench-adjustable me-2"></i>Services</h5>
    <a href="{{ route('services.create') }}" class="btn btn-accent">
        <i class="bi bi-plus me-1"></i> New Service
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" style="max-width:220px"
                   placeholder="Vehicle / Customer…">
            <select name="status" class="form-select" style="max-width:160px">
                <option value="">All Statuses</option>
                @foreach(['Pending','In Progress','Completed','Cancelled'] as $s)
                    <option {{ request('status')===$s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-secondary">Filter</button>
            @if(request()->anyFilled(['search','status']))
                <a href="{{ route('services.index') }}" class="btn btn-light">Clear</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Vehicle</th><th>Customer</th>
                        <th>Type</th><th>Mileage</th><th>Status</th>
                        <th>Payment</th><th>Date</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $s)
                    <tr onclick="location.href='{{ route('services.show',$s) }}'"
                        style="cursor:pointer">
                        <td class="text-muted small">{{ $s->id }}</td>
                        <td><strong>{{ $s->vehicle->registration_number }}</strong></td>
                       <td>{{ $s->vehicle->customer->name ?? '—' }}</td>
                        <td>
                            <span class="badge bg-{{ $s->service_type==='Full'?'primary':'secondary' }}">
                                {{ $s->service_type }}
                            </span>
                        </td>
                        <td class="small">{{ number_format($s->current_mileage) }} km</td>
                        <td><span class="badge bg-{{ $s->status_color }}">{{ $s->status }}</span></td>
                        <td>
                            <span class="badge bg-{{
                                $s->payment_status==='Paid' ? 'success' :
                                ($s->payment_status==='Partial' ? 'warning' : 'danger') }}">
                                {{ $s->payment_status }}
                            </span>
                        </td>
                        <td class="small text-muted">{{ $s->created_at->format('d M Y') }}</td>
                        <td onclick="event.stopPropagation()">
                            <a href="{{ route('services.show',$s) }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No services found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($services->hasPages())
    <div class="card-footer">{{ $services->links() }}</div>
    @endif
</div>
@endsection