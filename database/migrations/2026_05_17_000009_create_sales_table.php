<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('sale_number')->unique();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->foreignId('cashier_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('customer_id')->nullable()->constrained('customers')->onDelete('set null');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->string('payment_method');
            $table->string('payment_reference')->nullable();
            $table->string('status')->default('completed'); // completed, refunded, cancelled
            $table->text('notes')->nullable();
            $table->string('sync_status')->default('synced'); // synced, pending
            $table->string('device_uuid')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['branch_id', 'created_at']);
            $table->index('sale_number');
            $table->index('payment_method');
            $table->index('sync_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
