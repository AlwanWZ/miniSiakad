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
        Schema::create('task_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_task_id')->constrained('dosen_tasks')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete(); // Mahasiswa pengumpul
            $table->text('submission_text')->nullable(); // Isi submit
            $table->string('file_path')->nullable(); // File attachment
            $table->string('file_name')->nullable();
            $table->decimal('score', 5, 2)->nullable(); // Nilai dari dosen
            $table->text('feedback')->nullable(); // Umpan balik dosen
            $table->string('status')->default('submitted'); // submitted, graded, late
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();

            // Index untuk query cepat
            $table->index(['dosen_task_id', 'student_id']);
            $table->index(['student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_submissions');
    }
};
