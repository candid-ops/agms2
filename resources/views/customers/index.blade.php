@extends('layouts.app')
@section('title', 'Customers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0 fw-semibold"><i class="bi bi-people me-2"></i>Customers</h5>
    <a href="{{ route('customers.create') }}" class="btn btn-accent">
        <i class="bi bi-person-plus me-1"></i> Add Customer
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Search by name, phone, email or ID…">
            <button class="btn btn-outline-secondary">Search</button>
            @if(request('search'))
                <a href="{{ route('customers.index') }}" class="btn btn-light">Clear</a>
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
                        <th>#</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>ID No.</th>
                        <th>Vehicles</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $c)
                    <tr>
                        <td class="text-muted small">{{ $c->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-warning text-dark d-flex
                                            align-items-center justify-content-center"
                                     style="width:34px;height:34px;font-size:.75rem;font-weight:700">
                                    {{ $c->initials }}
                                </div>
                                <a href="{{ route('customers.show',$c) }}"
                                   class="fw-semibold text-decoration-none">
                                    {{ $c->name }}
                                </a>
                            </div>
                        </td>
                        <td>{{ $c->phone }}</td>
                        <td class="text-muted small">{{ $c->email ?? '–' }}</td>
                        <td class="text-muted small">{{ $c->id_number ?? '–' }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $c->vehicles_count }}</span>
                        </td>
                        <td>
                            <a href="{{ route('customers.show',$c) }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('customers.edit',$c) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('customers.destroy',$c) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Delete this customer?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No customers found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($customers->hasPages())
    <div class="card-footer">{{ $customers->links() }}</div>
    @endif
</div>
@endsection