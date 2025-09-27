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
        Schema::create('settings', function (Blueprint $table) {
            $table->id(); // Primary Key: id, int(11)
            $table->string('website_name', 256); // Nama website, varchar(256)
            $table->string('phone_number1', 15); // Nomor telepon utama, varchar(15)
            $table->string('phone_number2', 15)->nullable(); // Nomor telepon kedua, varchar(15), Yes (nullable)
            $table->string('email1', 80); // Email utama, varchar(80)
            $table->string('email2', 80)->nullable(); // Email kedua, varchar(80), Yes (nullable)
            $table->text('address'); // Alamat, text
            $table->text('maps')->nullable(); // Link maps, text, Yes (nullable)
            $table->string('logo', 80); // Logo website, varchar(80)
            $table->string('facebook_url', 256)->nullable(); // Link Facebook, varchar(256), Yes (nullable)
            $table->string('instagram_url', 256)->nullable(); // Link Instagram, varchar(256), Yes (nullable)
            $table->string('youtube_url', 256)->nullable(); // Link YouTube, varchar(256), Yes (nullable)
            $table->string('header_bussines_hour', 160); // Jam operasional header, varchar(160)
            $table->text('time_bussines_hour'); // Jam operasional detail, text
            $table->dateTime('created_at')->useCurrent(); // Tanggal dibuat, datetime
            $table->dateTime('updated_at')->useCurrent()->nullable(); // Tanggal diupdate, datetime, Yes (nullable)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
