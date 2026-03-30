@extends('layouts.app')
@section('title', 'Add Customer')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-person-plus me-2"></i>Add New Customer
            </div>
            <div class="card-body">
                <form action="{{ route('customers.store') }}" method="POST">
                    @csrf
                    @include('customers._form')
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check2 me-1"></i> Save Customer
                        </button>
                        <a href="{{ route('customers.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection