<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Customer <span class="text-danger">*</span></label>
        <select name="customer_id"
                class="form-select @error('customer_id') is-invalid @enderror" required>
            <option value="">-- Select Customer --</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}"
                    {{ old('customer_id', $vehicle->customer_id ?? $selectedCustomer?->id) == $c->id ? 'selected' : '' }}>
                    {{ $c->name }} ({{ $c->phone }})
                </option>
            @endforeach
        </select>
        @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Registration Number <span class="text-danger">*</span></label>
        <input type="text" name="registration_number" style="text-transform:uppercase"
               value="{{ old('registration_number', $vehicle->registration_number ?? '') }}"
               class="form-control @error('registration_number') is-invalid @enderror" required>
        @error('registration_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Make <span class="text-danger">*</span></label>
        <input type="text" name="make" value="{{ old('make', $vehicle->make ?? '') }}"
               class="form-control @error('make') is-invalid @enderror"
               required placeholder="Toyota, Nissan…">
        @error('make')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Model <span class="text-danger">*</span></label>
        <input type="text" name="model" value="{{ old('model', $vehicle->model ?? '') }}"
               class="form-control @error('model') is-invalid @enderror"
               required placeholder="Corolla, Vitz…">
        @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Year <span class="text-danger">*</span></label>
        <input type="number" name="year" value="{{ old('year', $vehicle->year ?? date('Y')) }}"
               class="form-control @error('year') is-invalid @enderror"
               min="1960" max="{{ date('Y')+1 }}" required>
        @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Color</label>
        <input type="text" name="color" value="{{ old('color', $vehicle->color ?? '') }}"
               class="form-control @error('color') is-invalid @enderror">
        @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Fuel Type <span class="text-danger">*</span></label>
        <select name="fuel_type"
                class="form-select @error('fuel_type') is-invalid @enderror" required>
            @foreach(['Petrol','Diesel','Electric','Hybrid'] as $f)
                <option {{ old('fuel_type', $vehicle->fuel_type ?? 'Petrol') === $f ? 'selected' : '' }}>
                    {{ $f }}
                </option>
            @endforeach
        </select>
        @error('fuel_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Engine Number</label>
        <input type="text" name="engine_number"
               value="{{ old('engine_number', $vehicle->engine_number ?? '') }}"
               class="form-control @error('engine_number') is-invalid @enderror">
        @error('engine_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Chassis Number</label>
        <input type="text" name="chassis_number"
               value="{{ old('chassis_number', $vehicle->chassis_number ?? '') }}"
               class="form-control @error('chassis_number') is-invalid @enderror">
        @error('chassis_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>