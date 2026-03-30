@extends('layouts.app')
@section('title','Edit Part')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header py-3"><i class="bi bi-pencil me-2"></i>Edit Part</div>
            <div class="card-body">
                <form action="{{ route('parts.update',[$service,$part]) }}" method="POST">
                    @csrf @method('PUT')
                    @include('parts._form')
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