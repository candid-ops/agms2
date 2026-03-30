@extends('layouts.app')
@section('title','Record Payment – Service #'.$service->id)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        {{-- Cost Summary --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="text-muted small">Total Bill</div>
                        <div class="fw-bold">KES {{ number_format($service->total_cost,2) }}</div>
                    </div>
                    <div class="col-4">
                        <div class="text-muted small">Total Paid</div>
                        <div class="fw-bold text-success">
                            KES {{ number_format($service->total_paid,2) }}
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-muted small">Balance</div>
                        <div class="fw-bold text-danger">
                            KES {{ number_format($service->balance,2) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-cash me-2"></i>Record Payment
            </div>
            <div class="card-body">
                <form action="{{ route('services.payments.store',$service) }}" method="POST">
                    @csrf
                    @include('payments._form')
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check2 me-1"></i> Save Payment
                        </button>
                        <a href="{{ route('services.show',$service) }}" class="btn btn-light">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection