<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seminars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')
                  ->constrained('users')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('speaker');
            $table->string('location');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('quota')->default(0);
            $table->unsignedInteger('registered_count')->default(0);
            $table->enum('status', ['draft', 'open', 'closed', 'cancelled'])->default('draft');
            $table->string('category');
            $table->string('poster')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('status');
            $table->index('category');
            $table->index('date');
            $table->index(['status', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seminars');
    }
};
