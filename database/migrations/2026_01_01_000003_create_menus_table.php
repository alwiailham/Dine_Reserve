<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel menus (katalog makanan/minuman, bukan keranjang belanja).
     * Foreign key restrictOnDelete agar kategori yang masih memiliki menu
     * tidak terhapus secara tidak sengaja.
     */
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->string('image')->nullable();
            $table->enum('availability', ['available', 'unavailable'])->default('available')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->timestamps();

            $table->index(['category_id', 'availability']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
