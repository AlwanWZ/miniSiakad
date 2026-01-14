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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('student')->after('avatar'); // student, dosen
            $table->string('nidn')->nullable()->after('role'); // NIDN untuk dosen
            $table->string('nip')->nullable()->after('nidn'); // NIP untuk dosen
            $table->string('faculty')->nullable()->after('nip'); // Fakultas
            $table->string('department')->nullable()->after('faculty'); // Prodi/Departemen
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nidn', 'nip', 'faculty', 'department']);
        });
    }
};
