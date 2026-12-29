<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel dining_tables untuk master meja restoran.
     */
    public function up(): void
    {
        Schema::create('dining_tables', function (Blueprint $table) {
            $table->id();
            $table->string('table_number', 20)->unique();
            $table->unsignedInteger('capacity')->index();
            $table->enum('location', ['Indoor', 'Outdoor', 'VIP'])->default('Indoor')->index();
            $table->enum('status', ['available', 'maintenance', 'inactive'])->default('available')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dining_tables');
    }
};
