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
        Schema::create('catalogs', function (Blueprint $table) {
            $table->id('catalog_id'); // Primary Key: catalog_id, bigint
            $table->string('name', 80); // Nama Paket Wedding, varchar(80)
            $table->string('images', 100)->nullable(); // Gambar utama paket, varchar(100), Yes (nullable)
            $table->text('description')->nullable(); // Deskripsi lengkap paket, TEXT, Yes (nullable)
            $table->decimal('price', 10, 2); // Harga paket, decimal(10,2)
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalogs');
    }
};
