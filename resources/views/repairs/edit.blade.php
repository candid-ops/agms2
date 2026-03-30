@extends('layouts.app')
@section('title','Edit Repair')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header py-3"><i class="bi bi-pencil me-2"></i>Edit Repair</div>
            <div class="card-body">
                <form action="{{ route('repairs.update',[$service,$repair]) }}" method="POST">
                    @csrf @method('PUT')
                    @include('repairs._form')
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check2 me-1"></i> Update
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