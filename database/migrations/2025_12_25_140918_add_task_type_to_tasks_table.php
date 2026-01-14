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
        Schema::table('tasks', function (Blueprint $table) {
            // Add task_type column jika belum ada
            if (!Schema::hasColumn('tasks', 'task_type')) {
                $table->string('task_type')->default('user_created')->after('progress');
                // task_type: 'user_created' atau 'dosen_created'
            }

            // Add created_by column untuk tracking siapa yang membuat tugas
            if (!Schema::hasColumn('tasks', 'created_by')) {
                $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null')->after('task_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['task_type', 'created_by']);
        });
    }
};
