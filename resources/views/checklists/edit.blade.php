@extends('layouts.app')
@section('title', 'Checklist – Service #' . $service->id)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-clipboard-check me-2"></i>
                Inspection Checklist — Service #{{ $service->id }}
                <span class="text-muted ms-2 small">
                    {{ $service->vehicle->registration_number }}
                </span>
            </div>
            <div class="card-body">
                <form action="{{ route('checklists.update',$service) }}" method="POST">
                    @csrf @method('PUT')

                    @foreach($groups as $groupName => $items)
                    <h6 class="fw-semibold text-muted text-uppercase small mb-2 mt-3">
                        {{ $groupName }}
                    </h6>
                    <div class="row g-2 mb-2">
                        @foreach($items as $item)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox"
                                       name="{{ $item }}" id="{{ $item }}"
                                       {{ old($item, $checklist->$item ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="{{ $item }}">
                                    {{ ucwords(str_replace('_',' ',$item)) }}
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endforeach

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" class="form-control" rows="3"
                                  placeholder="Any additional observations…">
                            {{- old('notes', $checklist->notes ?? '') -}}
                        </textarea>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check2 me-1"></i> Save Checklist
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