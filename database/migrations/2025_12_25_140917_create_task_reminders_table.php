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
        Schema::create('task_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('reminder_type'); // user_created, dosen_created
            $table->enum('reminder_time', ['on_deadline', '1_day_before', '3_days_before', '1_week_before', 'custom'])->default('1_day_before');
            $table->time('reminder_time_custom')->nullable(); // untuk tipe custom
            $table->boolean('is_sent')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('reminder_count')->default(0); // berapa kali reminder sudah dikirim
            $table->json('reminder_history')->nullable(); // history kapan reminder dikirim
            $table->timestamps();
            
            // Indices untuk performa query
            $table->index(['user_id', 'is_active']);
            $table->index(['task_id', 'is_sent']);
            $table->index(['reminder_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_reminders');
    }
};
