<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone')->nullable();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->decimal('weight', 8, 2)->default(1);
            $table->enum('speed', ['reguler', 'express'])->default('reguler');
            $table->enum('delivery_type', ['drop_point', 'antar_jemput'])->default('drop_point');
            $table->integer('express_fee')->default(0);
            $table->integer('delivery_fee')->default(0);
            $table->integer('points_used')->default(0);
            $table->integer('points_discount')->default(0);
            $table->string('voucher_code')->nullable();
            $table->integer('voucher_discount')->default(0);
            $table->integer('total_price');
            $table->enum('payment_method', ['cash', 'qris', 'transfer'])->default('cash');
            $table->enum('payment_status', ['Belum Lunas', 'Lunas'])->default('Belum Lunas');
            $table->enum('laundry_status', ['Diterima', 'Dicuci', 'Disetrika', 'Selesai', 'Diambil'])->default('Diterima');
            $table->text('notes')->nullable();
            $table->date('estimated_finish')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
