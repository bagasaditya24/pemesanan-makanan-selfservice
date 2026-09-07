<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('order_code')->unique(); // Contoh: ORD-1024
        $table->foreignId('table_id')->constrained()->cascadeOnDelete();
        $table->string('customer_name');
        $table->decimal('total_amount', 10, 2);
        $table->enum('payment_method', ['cash', 'qris'])->default('cash');
        $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid');
        $table->string('order_status')->default('pending');        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
