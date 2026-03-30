<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label fw-semibold">Part Name <span class="text-danger">*</span></label>
        <input type="text" name="part_name"
               value="{{ old('part_name', $part->part_name ?? '') }}"
               class="form-control @error('part_name') is-invalid @enderror" required>
        @error('part_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Part Number</label>
        <input type="text" name="part_number"
               value="{{ old('part_number', $part->part_number ?? '') }}"
               class="form-control @error('part_number') is-invalid @enderror">
        @error('part_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
        <input type="number" name="quantity" id="qty"
               value="{{ old('quantity', $part->quantity ?? 1) }}"
               class="form-control @error('quantity') is-invalid @enderror" min="1" required>
        @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Unit Price (KES) <span class="text-danger">*</span></label>
        <input type="number" step="0.01" name="unit_price" id="unit"
               value="{{ old('unit_price', $part->unit_price ?? '') }}"
               class="form-control @error('unit_price') is-invalid @enderror" min="0" required>
        @error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Total Price</label>
        <input type="text" id="total-preview" class="form-control" readonly
               placeholder="Auto-calculated">
    </div>
</div>

@push('scripts')
<script>
    const qty  = document.getElementById('qty');
    const unit = document.getElementById('unit');
    const tot  = document.getElementById('total-preview');
    function calc() {
        const v = (parseFloat(qty.value)||0) * (parseFloat(unit.value)||0);
        tot.value = v > 0 ? 'KES ' + v.toFixed(2) : '';
    }
    qty.addEventListener('input', calc);
    unit.addEventListener('input', calc);
    calc();
</script>
@endpush