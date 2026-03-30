<div class="row g-3">
    <div class="col-12">
        <label class="form-label fw-semibold">Diagnosis <span class="text-danger">*</span></label>
        <textarea name="diagnosis"
                  class="form-control @error('diagnosis') is-invalid @enderror"
                  rows="3" required>{{ old('diagnosis', $repair->diagnosis ?? '') }}</textarea>
        @error('diagnosis')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Repair Action <span class="text-danger">*</span></label>
        <textarea name="repair_action"
                  class="form-control @error('repair_action') is-invalid @enderror"
                  rows="3" required>{{ old('repair_action', $repair->repair_action ?? '') }}</textarea>
        @error('repair_action')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Labour Cost (KES) <span class="text-danger">*</span></label>
        <input type="number" step="0.01" name="labour_cost"
               value="{{ old('labour_cost', $repair->labour_cost ?? '') }}"
               class="form-control @error('labour_cost') is-invalid @enderror" min="0" required>
        @error('labour_cost')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach(['Pending','In Progress','Completed'] as $s)
                <option {{ old('status', $repair->status ?? 'Pending') === $s ? 'selected' : '' }}>
                    {{ $s }}
                </option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Technician</label>
        <input type="text" name="technician"
               value="{{ old('technician', $repair->technician ?? '') }}"
               class="form-control @error('technician') is-invalid @enderror">
        @error('technician')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>