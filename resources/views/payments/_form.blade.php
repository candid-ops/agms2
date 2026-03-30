<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Amount (KES) <span class="text-danger">*</span></label>
        <input type="number" step="0.01" name="amount"
               value="{{ old('amount', $payment->amount ?? '') }}"
               class="form-control @error('amount') is-invalid @enderror" min="1" required>
        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Payment Date <span class="text-danger">*</span></label>
        <input type="date" name="payment_date"
               value="{{ old('payment_date', isset($payment->payment_date)
                   ? $payment->payment_date->format('Y-m-d') : date('Y-m-d')) }}"
               class="form-control @error('payment_date') is-invalid @enderror" required>
        @error('payment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Payment Method <span class="text-danger">*</span></label>
        <select name="payment_method" id="payment_method"
                class="form-select @error('payment_method') is-invalid @enderror" required>
            <option value="Cash"
                {{ old('payment_method', $payment->payment_method ?? 'Cash') === 'Cash' ? 'selected' : '' }}>
                Cash
            </option>
            <option value="M-Pesa"
                {{ old('payment_method', $payment->payment_method ?? '') === 'M-Pesa' ? 'selected' : '' }}>
                M-Pesa
            </option>
        </select>
        @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach(['Unpaid','Partial','Paid'] as $s)
                <option {{ old('status', $payment->status ?? 'Paid') === $s ? 'selected' : '' }}>
                    {{ $s }}
                </option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- M-Pesa fields --}}
    <div id="mpesa-fields" @if(old('payment_method', $payment->payment_method ?? 'Cash') !== 'M-Pesa') style="display:none" @endif>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:#4CAF50">
                    <i class="bi bi-phone me-1"></i>M-Pesa Transaction Code
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="mpesa_transaction_code"
                       value="{{ old('mpesa_transaction_code',
                           $payment->mpesa_transaction_code ?? '') }}"
                       class="form-control @error('mpesa_transaction_code') is-invalid @enderror"
                       placeholder="e.g. QHX123ABC456"
                       style="text-transform:uppercase">
                @error('mpesa_transaction_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">M-Pesa Phone</label>
                <input type="text" name="mpesa_phone"
                       value="{{ old('mpesa_phone', $payment->mpesa_phone ?? '') }}"
                       class="form-control @error('mpesa_phone') is-invalid @enderror"
                       placeholder="+254700000000">
                @error('mpesa_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Notes</label>
        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $payment->notes ?? '') }}</textarea>
    </div>
</div>

@push('scripts')
<script>
    const method = document.getElementById('payment_method');
    const mpesa  = document.getElementById('mpesa-fields');
    
    method.addEventListener('change', () => {
        mpesa.style.display = method.value === 'M-Pesa' ? '' : 'none';
    });
</script>
@endpush