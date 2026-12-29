<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel reservations.
     * Menyimpan dp_amount saat reservasi dibuat agar perubahan nominal DP
     * di pengaturan restoran tidak memengaruhi data reservasi lama.
     */
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('dining_table_id')
                ->constrained('dining_tables')
                ->restrictOnDelete();
            $table->string('booking_code', 30)->unique();
            $table->date('reservation_date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('guest_count');
            $table->decimal('dp_amount', 12, 2)->default(0);
            $table->enum('status', [
                'pending',
                'confirmed',
                'seated',
                'completed',
                'cancelled',
                'rejected',
                'expired',
            ])->default('pending')->index();
            $table->text('customer_notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            // Index gabungan untuk mempercepat pemeriksaan benturan jadwal (overlap)
            $table->index(['dining_table_id', 'reservation_date', 'status'], 'idx_table_date_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
