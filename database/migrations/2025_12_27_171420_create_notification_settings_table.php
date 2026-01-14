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
        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            $table->boolean('task_notifications')->default(true);
            $table->boolean('schedule_notifications')->default(true);
            $table->boolean('message_notifications')->default(true);
            $table->boolean('announcement_notifications')->default(true);
            $table->boolean('email_notifications')->default(false);
            $table->time('quiet_hours_start')->nullable(); // jangan kirim notif jam ini
            $table->time('quiet_hours_end')->nullable();
            $table->enum('notification_frequency', ['all', 'daily_digest', 'weekly_digest'])->default('all');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_settings');
    }
};
