@extends('layouts.app')
@section('title', $customer->name)

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center py-4">
                <div class="rounded-circle bg-warning text-dark d-flex align-items-center
                            justify-content-center mx-auto mb-3"
                     style="width:72px;height:72px;font-size:1.6rem;font-weight:700">
                    {{ $customer->initials }}
                </div>
                <h5 class="fw-bold mb-0">{{ $customer->name }}</h5>
                <p class="text-muted small mb-3">Customer #{{ $customer->id }}</p>
                <div class="text-start">
                    <p class="mb-1">
                        <i class="bi bi-telephone me-2 text-muted"></i>{{ $customer->phone }}
                    </p>
                    @if($customer->email)
                    <p class="mb-1">
                        <i class="bi bi-envelope me-2 text-muted"></i>{{ $customer->email }}
                    </p>
                    @endif
                    @if($customer->id_number)
                    <p class="mb-1">
                        <i class="bi bi-card-text me-2 text-muted"></i>{{ $customer->id_number }}
                    </p>
                    @endif
                    @if($customer->address)
                    <p class="mb-1">
                        <i class="bi bi-geo-alt me-2 text-muted"></i>{{ $customer->address }}
                    </p>
                    @endif
                </div>
            </div>
            <div class="card-footer d-flex gap-2">
                <a href="{{ route('customers.edit',$customer) }}"
                   class="btn btn-sm btn-outline-primary flex-fill">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
                <a href="{{ route('vehicles.create', ['customer_id'=>$customer->id]) }}"
                   class="btn btn-sm btn-accent flex-fill">
                    <i class="bi bi-car-front me-1"></i> Add Vehicle
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-car-front me-2"></i>Vehicles ({{ $customer->vehicles->count() }})
            </div>
            <div class="card-body p-0">
                @forelse($customer->vehicles as $v)
                <div class="p-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-dark me-2">{{ $v->registration_number }}</span>
                            <strong>{{ $v->full_name }}</strong>
                            <span class="text-muted ms-2 small">
                                {{ $v->color }} · {{ $v->fuel_type }}
                            </span>
                        </div>
                        <a href="{{ route('vehicles.show',$v) }}"
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-eye"></i> View
                        </a>
                    </div>
                    <div class="mt-2 small text-muted">
                        {{ $v->services->count() }} service(s)
                        @if($v->latest_service)
                            · Last: {{ $v->latest_service->created_at->format('d M Y') }}
                        @endif
                    </div>
                </div>
                @empty
                <div class="p-4 text-center text-muted">No vehicles registered yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection