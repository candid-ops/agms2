@extends('layouts.app')
@section('title','Add Repair – Service #'.$service->id)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-tools me-2"></i>Add Repair – Service #{{ $service->id }}
            </div>
            <div class="card-body">
                <form action="{{ route('services.repairs.store',$service) }}" method="POST">
                    @csrf
                    @include('repairs._form')
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check2 me-1"></i> Save Repair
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