<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel table_features untuk fasilitas opsional meja
     * (contoh: Dekat jendela, Area outdoor, Ruang privat).
     */
    public function up(): void
    {
        Schema::create('table_features', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_features');
    }
};
