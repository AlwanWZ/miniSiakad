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
        Schema::create('student_khs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('lecturer_id')->nullable()->constrained('users')->onDelete('set null');
            $table->integer('semester');
            $table->string('course_code');
            $table->string('course_name');
            $table->integer('credit')->default(3);
            $table->string('grade')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->decimal('grade_point', 3, 2)->nullable();
            $table->string('status')->default('active'); // active, passed, failed, withdrawn
            $table->text('notes')->nullable();
            $table->string('firebase_ref')->nullable();
            $table->timestamps();
            
            // Indexes for faster queries
            $table->index('student_id');
            $table->index('semester');
            $table->index(['student_id', 'semester']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_khs');
    }
};
