@extends('layouts.app')
@section('title', $vehicle->registration_number)

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-dark text-white d-flex align-items-center
                                justify-content-center"
                         style="width:54px;height:54px;">
                        <i class="bi bi-car-front fs-5"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold">{{ $vehicle->registration_number }}</h5>
                        <span class="text-muted small">{{ $vehicle->full_name }}</span>
                    </div>
                </div>
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th class="text-muted">Owner</th>
                        <td>
                            <a href="{{ route('customers.show',$vehicle->customer) }}">
                                {{ $vehicle->customer->name }}
                            </a>
                        </td>
                    </tr>
                    <tr><th class="text-muted">Color</th><td>{{ $vehicle->color ?? '–' }}</td></tr>
                    <tr><th class="text-muted">Fuel</th><td>{{ $vehicle->fuel_type }}</td></tr>
                    <tr><th class="text-muted">Engine #</th><td>{{ $vehicle->engine_number ?? '–' }}</td></tr>
                    <tr><th class="text-muted">Chassis #</th><td>{{ $vehicle->chassis_number ?? '–' }}</td></tr>
                </table>
            </div>
            <div class="card-footer d-flex gap-2">
                <a href="{{ route('vehicles.edit',$vehicle) }}"
                   class="btn btn-sm btn-outline-primary flex-fill">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
                <a href="{{ route('services.create', ['vehicle_id'=>$vehicle->id]) }}"
                   class="btn btn-sm btn-accent flex-fill">
                    <i class="bi bi-wrench me-1"></i> New Service
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-clock-history me-2"></i>
                Service History ({{ $vehicle->services->count() }})
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th><th>Date</th><th>Type</th>
                                <th>Mileage</th><th>Status</th><th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vehicle->services as $s)
                            <tr>
                                <td class="text-muted small">{{ $s->id }}</td>
                                <td class="small">{{ $s->created_at->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-{{ $s->service_type==='Full'?'primary':'secondary' }}">
                                        {{ $s->service_type }}
                                    </span>
                                </td>
                                <td class="small">{{ number_format($s->current_mileage) }} km</td>
                                <td>
                                    <span class="badge bg-{{ $s->status_color }}">{{ $s->status }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('services.show',$s) }}"
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No services recorded.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection