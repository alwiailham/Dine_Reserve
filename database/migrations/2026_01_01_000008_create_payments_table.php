<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel payments untuk mencatat pembayaran DP manual
     * beserta bukti transfer dan status verifikasi admin.
     * Relasi hasMany ke reservations agar pelanggan dapat mengunggah ulang
     * bukti pembayaran jika bukti sebelumnya ditolak, tanpa kehilangan riwayat.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')
                ->constrained('reservations')
                ->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->enum('payment_method', ['bank_transfer', 'qris', 'e_wallet'])->default('bank_transfer');
            $table->string('sender_name', 150)->nullable();
            $table->string('proof_image')->nullable();
            $table->enum('payment_status', [
                'unpaid',
                'waiting_verification',
                'verified',
                'rejected',
            ])->default('unpaid')->index();
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_notes')->nullable();
            $table->timestamps();

            $table->index(['reservation_id', 'payment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
