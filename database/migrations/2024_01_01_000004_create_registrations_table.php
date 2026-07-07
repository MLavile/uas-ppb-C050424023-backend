<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();
            $table->foreignId('seminar_id')
                  ->constrained('seminars')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('notes')->nullable()->comment('Catatan dari mahasiswa saat mendaftar');
            $table->text('rejection_reason')->nullable()->comment('Alasan penolakan dari panitia');
            $table->foreignId('approved_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            // Satu mahasiswa hanya bisa mendaftar sekali di satu seminar
            $table->unique(['user_id', 'seminar_id']);

            $table->index('status');
            $table->index(['seminar_id', 'status']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
