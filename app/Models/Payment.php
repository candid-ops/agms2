<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'customer_id',                  // ✅ added
        'amount',
        'payment_method',
        'mpesa_phone',
        'mpesa_transaction_code',
        'mpesa_checkout_request_id',    // ✅ added
        'mpesa_merchant_request_id',    // ✅ added
        'mpesa_receipt_number',         // ✅ added
        'mpesa_result_code',            // ✅ added
        'mpesa_result_desc',            // ✅ added
        'mpesa_transaction_date',       // ✅ added
        'status',
        'payment_date',
        'notes',
    ];

    protected $casts = [
        'amount'                 => 'decimal:2',
        'payment_date'           => 'date',
        'mpesa_transaction_date' => 'datetime',  // ✅ added
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class); // ✅ added
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'Unpaid'    => 'danger',
            'Pending'   => 'warning',   // ✅ added
            'Partial'   => 'info',
            'Paid'      => 'success',
            'Failed'    => 'danger',    // ✅ added
            'Cancelled' => 'secondary', // ✅ added
            default     => 'secondary',
        };
    }
}