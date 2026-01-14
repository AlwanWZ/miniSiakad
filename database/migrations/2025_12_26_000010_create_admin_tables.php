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
        Schema::create('prodi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_prodi')->unique();
            $table->string('nama_prodi');
            $table->enum('jenis', ['D3', 'S1', 'S2', 'S3']);
            $table->text('deskripsi')->nullable();
            $table->integer('durasi_studi');
            $table->integer('total_sks');
            $table->timestamps();
        });

        Schema::create('mata_kuliah', function (Blueprint $table) {
            $table->id();
            $table->string('kode_mk')->unique();
            $table->string('nama_mk');
            $table->integer('sks');
            $table->integer('semester');
            $table->enum('jenis', ['Wajib', 'Pilihan']);
            $table->foreignId('prodi_id')->constrained('prodi')->onDelete('cascade');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('semester', function (Blueprint $table) {
            $table->id();
            $table->string('nama_semester');
            $table->string('tahun_akademik');
            $table->date('tanggal_mulai');
            $table->date('tanggal_akhir');
            $table->date('batas_input_nilai');
            $table->enum('status', ['Aktif', 'Akan Datang', 'Selesai'])->default('Akan Datang');
            $table->timestamps();
        });

        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kelas')->unique();
            $table->string('nama_kelas');
            $table->foreignId('prodi_id')->constrained('prodi')->onDelete('cascade');
            $table->integer('semester');
            $table->integer('kapasitas');
            $table->integer('jumlah_mahasiswa')->default(0);
            $table->foreignId('wali_kelas_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('jadwal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliah')->onDelete('cascade');
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->foreignId('dosen_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('semester_id')->constrained('semester')->onDelete('cascade');
            $table->enum('hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('ruangan')->nullable();
            $table->timestamps();
        });

        Schema::create('khs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliah')->onDelete('cascade');
            $table->foreignId('semester_id')->constrained('semester')->onDelete('cascade');
            $table->decimal('nilai_akhir', 5, 2)->nullable();
            $table->string('grade')->nullable();
            $table->enum('status', ['Belum Input', 'Dalam Proses', 'Sudah Selesai'])->default('Belum Input');
            $table->timestamps();
        });

        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('isi');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('target', ['Semua User', 'Hanya Dosen', 'Hanya Mahasiswa']);
            $table->enum('status', ['Aktif', 'Draf', 'Selesai'])->default('Draf');
            $table->timestamp('tanggal_publikasi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
        Schema::dropIfExists('khs');
        Schema::dropIfExists('jadwal');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('semester');
        Schema::dropIfExists('mata_kuliah');
        Schema::dropIfExists('prodi');
    }
};
