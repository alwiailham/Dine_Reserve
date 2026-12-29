<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel restaurant_settings untuk profil restoran, jam operasional,
     * durasi reservasi standar, nominal DP, informasi rekening/QRIS,
     * dan kebijakan pembatalan.
     */
    public function up(): void
    {
        Schema::create('restaurant_settings', function (Blueprint $table) {
            $table->id();
            $table->string('restaurant_name', 150)->default('DineReserve');
            $table->text('description')->nullable();
            $table->string('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->time('opening_time')->default('10:00:00');
            $table->time('closing_time')->default('22:00:00');
            $table->unsignedInteger('reservation_duration_minutes')->default(120);
            $table->decimal('dp_amount', 12, 2)->default(50000);
            $table->string('bank_name', 100)->nullable();
            $table->string('bank_account_number', 50)->nullable();
            $table->string('bank_account_holder', 150)->nullable();
            $table->string('qris_image')->nullable();
            $table->unsignedInteger('cancellation_hours_before')->default(2);
            $table->text('cancellation_policy')->nullable();
            $table->string('maps_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_settings');
    }
};
