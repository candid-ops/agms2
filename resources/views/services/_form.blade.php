<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Vehicle <span class="text-danger">*</span></label>
        <select id="vehicle_id" name="vehicle_id"
                class="form-select @error('vehicle_id') is-invalid @enderror" required>
            <option value="">-- Select Vehicle --</option>
            @foreach($vehicles as $v)
                <option value="{{ $v->id }}"
                    {{ old('vehicle_id', $service->vehicle_id ?? $selectedVehicle?->id) == $v->id ? 'selected' : '' }}>
                   {{ $v->registration_number }} – {{ $v->customer->name ?? '—' }}
                    ({{ $v->make }} {{ $v->model }})
                </option>
            @endforeach
        </select>
        @error('vehicle_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Service Type <span class="text-danger">*</span></label>
        <select name="service_type"
                class="form-select @error('service_type') is-invalid @enderror" required>
            @foreach(['Regular','Full'] as $t)
                <option {{ old('service_type', $service->service_type ?? '') === $t ? 'selected' : '' }}>
                    {{ $t }}
                </option>
            @endforeach
        </select>
        @error('service_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Driver Name</label>
        <input type="text" name="driver_name"
               value="{{ old('driver_name', $service->driver_name ?? '') }}"
               class="form-control @error('driver_name') is-invalid @enderror">
        @error('driver_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Driver Phone</label>
        <input type="text" name="driver_phone"
               value="{{ old('driver_phone', $service->driver_phone ?? '') }}"
               class="form-control @error('driver_phone') is-invalid @enderror">
        @error('driver_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Current Mileage (km) <span class="text-danger">*</span></label>
        <input type="number" name="current_mileage"
               value="{{ old('current_mileage', $service->current_mileage ?? '') }}"
               class="form-control @error('current_mileage') is-invalid @enderror"
               min="0" required>
        @error('current_mileage')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Next Service Mileage (km)</label>
        <input type="number" name="next_service_mileage"
               value="{{ old('next_service_mileage', $service->next_service_mileage ?? '') }}"
               class="form-control @error('next_service_mileage') is-invalid @enderror" min="0">
        @error('next_service_mileage')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Next Service Date</label>
        <input type="date" name="next_service_date"
               value="{{ old('next_service_date', isset($service->next_service_date) ? $service->next_service_date->format('Y-m-d') : '') }}"
               class="form-control @error('next_service_date') is-invalid @enderror">
        @error('next_service_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    @isset($service->id)
    <div class="col-md-4">
        <label class="form-label fw-semibold">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach(['Pending','In Progress','Completed','Cancelled'] as $s)
                <option {{ old('status', $service->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @endisset

    <div class="col-12">
        <label class="form-label fw-semibold">Notes</label>
        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror"
                  rows="2">{{ old('notes', $service->notes ?? '') }}</textarea>
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>