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
            $table->id(); // Primary Key: id, bigint
            $table->string('order_number', 20)->unique(); // Nomor pesanan unik, VARCHAR(20)

            // Foreign Key ke table catalogs (disesuaikan menjadi bigint)
            $table->foreignId('catalog_id')->constrained('catalogs', 'catalog_id');

            $table->string('customer_name', 100); // Nama lengkap pemesan, VARCHAR(100)
            $table->string('customer_email', 100); // Email pemesan, VARCHAR(100)
            $table->string('customer_phone', 20); // Nomor telepon pemesan, VARCHAR(20)
            $table->date('wedding_date'); // Tanggal pernikahan, DATE
            $table->decimal('total_price', 12, 2); // Total harga pesanan, DECIMAL(12,2)
            $table->enum('status', ['REQUESTTED', 'APPROVED'])->default('REQUESTTED'); // Status pesanan, ENUM

            $table->timestamps(); // created_at dan updated_at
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
