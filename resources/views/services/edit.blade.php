@extends('layouts.app')
@section('title', 'Edit Service #' . $service->id)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-pencil me-2"></i>Edit Service #{{ $service->id }}
            </div>
            <div class="card-body">
                <form action="{{ route('services.update',$service) }}" method="POST">
                    @csrf @method('PUT')
                    @include('services._form')
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check2 me-1"></i> Update Service
                        </button>
                        <a href="{{ route('services.show',$service) }}" class="btn btn-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection