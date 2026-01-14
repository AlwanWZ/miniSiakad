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
        Schema::create('marked_dates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('color')->default('#3b82f6'); // hex color
            $table->enum('type', ['task_deadline', 'schedule_important', 'personal', 'announcement'])->default('personal');
            $table->string('related_model_type')->nullable(); // Task, Schedule, Announcement, etc
            $table->unsignedBigInteger('related_model_id')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marked_dates');
    }
};
