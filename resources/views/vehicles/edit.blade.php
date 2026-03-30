@extends('layouts.app')
@section('title','Edit Vehicle')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-pencil me-2"></i>Edit Vehicle
            </div>
            <div class="card-body">
                <form action="{{ route('vehicles.update',$vehicle) }}" method="POST">
                    @csrf @method('PUT')
                    @include('vehicles._form')
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check2 me-1"></i> Update
                        </button>
                        <a href="{{ route('vehicles.show',$vehicle) }}" class="btn btn-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection