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
        Schema::create('notification_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('message');
            $table->enum('type', ['task', 'schedule', 'message', 'announcement', 'system'])->default('system');
            $table->enum('frequency', ['daily', 'weekly', 'once', 'custom'])->default('daily');
            $table->time('send_time'); // jam berapa dikirim
            $table->json('days')->nullable(); // untuk weekly: ['Monday', 'Tuesday', ...]
            $table->date('send_date')->nullable(); // untuk once/custom
            $table->boolean('is_active')->default(true);
            $table->string('related_type')->nullable(); // Task, Schedule, etc
            $table->json('data')->nullable();
            $table->timestamp('last_sent_at')->nullable();
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('type');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_schedules');
    }
};
