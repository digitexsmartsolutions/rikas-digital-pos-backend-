<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('losses', function (Blueprint $table) {
            $table->id();
            $table->string('loss_number')->unique();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('loss_amount', 12, 2);
            $table->string('reason'); // damaged, expired, missing, other
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->foreignId('reported_by')->constrained('users')->onDelete('restrict');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->date('loss_date');
            $table->timestamps();

            $table->index(['branch_id', 'loss_date']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('losses');
    }
};
