<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')
                  ->constrained('services')
                  ->onDelete('cascade');
            $table->foreignId('customer_id')
                  ->constrained('customers')
                  ->onDelete('cascade');

            $table->decimal('amount', 10, 2);
            $table->enum('payment_method', ['Cash', 'M-Pesa'])->default('Cash');

            // M-Pesa fields
            $table->string('mpesa_phone')->nullable();
            $table->string('mpesa_transaction_code')->nullable();
            $table->string('mpesa_checkout_request_id')->nullable();
            $table->string('mpesa_merchant_request_id')->nullable();
            $table->string('mpesa_receipt_number')->nullable();
            $table->integer('mpesa_result_code')->nullable();
            $table->string('mpesa_result_desc')->nullable();
            $table->timestamp('mpesa_transaction_date')->nullable();

            $table->enum('status', ['Unpaid', 'Pending', 'Partial', 'Paid', 'Failed', 'Cancelled'])
                  ->default('Unpaid');

            $table->date('payment_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Indexes for fast M-Pesa callback lookups
            $table->index('mpesa_checkout_request_id');
            $table->index('mpesa_receipt_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};