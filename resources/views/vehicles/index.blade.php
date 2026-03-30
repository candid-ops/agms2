@extends('layouts.app')
@section('title', 'The Fleet')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0 fw-semibold"><i class="bi bi-car-front-fill me-2" style="color:var(--gold2)"></i>The Fleet</h5>
    <a href="{{ route('vehicles.create') }}" class="btn btn-accent">
        <i class="bi bi-plus me-1"></i> Register Ship
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Reg. no., make, model or captain…">
            <button class="btn btn-outline-secondary">Search</button>
            @if(request('search'))
                <a href="{{ route('vehicles.index') }}" class="btn btn-light">Clear</a>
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
                        <th>Reg. No.</th>
                        <th>Make / Model</th>
                        <th>Year</th>
                        <th>Owner</th>
                        <th>Fuel</th>
                        <th>Color</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $v)
                    <tr onclick="location.href='{{ route('vehicles.show',$v) }}'"
                        style="cursor:pointer">
                        <td><strong>{{ $v->registration_number }}</strong></td>
                        <td>{{ $v->make }} {{ $v->model }}</td>
                        <td>{{ $v->year }}</td>
                        <td>
                            @if($v->customer)
                                <a href="{{ route('customers.show',$v->customer) }}"
                                   onclick="event.stopPropagation()"
                                   class="text-decoration-none">
                                    {{ $v->customer->name }}
                                </a>
                            @else
                                <span style="color:var(--muted);font-size:.85rem">— No Owner —</span>
                            @endif
                        </td>
                        <td class="small">{{ $v->fuel_type }}</td>
                        <td class="small">{{ $v->color ?? '–' }}</td>
                        <td onclick="event.stopPropagation()">
                            <a href="{{ route('vehicles.show',$v) }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('vehicles.edit',$v) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('vehicles.destroy',$v) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Delete vehicle?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No ships in the fleet yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($vehicles->hasPages())
    <div class="card-footer">{{ $vehicles->links() }}</div>
    @endif
</div>
@endsection