<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel pivot many-to-many antara dining_tables dan table_features.
     */
    public function up(): void
    {
        Schema::create('dining_table_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dining_table_id')
                ->constrained('dining_tables')
                ->cascadeOnDelete();
            $table->foreignId('table_feature_id')
                ->constrained('table_features')
                ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['dining_table_id', 'table_feature_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dining_table_features');
    }
};
