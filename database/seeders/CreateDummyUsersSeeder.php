<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateDummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // MAHASISWA - FAKULTAS KOMPUTER

        // 1. Mahasiswa - Prodi Sistem Informasi
        User::firstOrCreate(
            ['nim' => '232505001'],
            [
                'nim' => '232505001',
                'name' => 'Alwan Malik',
                'email' => 'alwan.malik@student.ac.id',
                'password' => Hash::make('232505001'),
                'role' => 'mahasiswa',
                'faculty' => 'Fakultas Komputer',
                'department' => 'Sistem Informasi',
                'phone' => '081234567890',
                'address' => 'Jl. Pendidikan No. 123',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
                'avatar' => null,
                'password_changed_at' => now(), // Set to show profile complete
            ]
        );

        // 2. Mahasiswa - Prodi Bisnis Digital
        User::firstOrCreate(
            ['nim' => '232515001'],
            [
                'nim' => '232515001',
                'name' => 'Siti Nur Aini',
                'email' => 'siti.aini@student.ac.id',
                'password' => Hash::make('232515001'),
                'role' => 'mahasiswa',
                'faculty' => 'Fakultas Komputer',
                'department' => 'Bisnis Digital',
                'phone' => '082345678901',
                'address' => 'Jl. Teknologi No. 456',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'avatar' => null,
                'password_changed_at' => now(),
            ]
        );

        // 3. Mahasiswa - Prodi Komputasi Akuntansi
        User::firstOrCreate(
            ['nim' => '232525001'],
            [
                'nim' => '232525001',
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@student.ac.id',
                'password' => Hash::make('232525001'),
                'role' => 'mahasiswa',
                'faculty' => 'Fakultas Komputer',
                'department' => 'Komputasi Akuntansi',
                'phone' => '083456789012',
                'address' => 'Jl. Finansial No. 789',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'avatar' => null,
                'password_changed_at' => now(),
            ]
        );

        // DOSEN - FAKULTAS KOMPUTER

        // 1. Dosen - Sistem Informasi
        User::firstOrCreate(
            ['nim' => 'DOSEN0001'],
            [
                'nim' => 'DOSEN0001',
                'nidn' => '0001012345',
                'name' => 'Dr. Ahmad Wijaya, S.Kom., M.Eng.',
                'email' => 'ahmad.wijaya@lecturer.ac.id',
                'password' => Hash::make('DOSEN001'),
                'role' => 'dosen',
                'faculty' => 'Fakultas Komputer',
                'department' => 'Sistem Informasi',
                'phone' => '085123456789',
                'address' => 'Jl. Prof. Soedarto No. 100',
                'city' => 'Semarang',
                'province' => 'Jawa Tengah',
                'avatar' => null,
                'password_changed_at' => now(),
            ]
        );

        // 2. Dosen - Sistem Informasi
        User::firstOrCreate(
            ['nim' => 'DOSEN0002'],
            [
                'nim' => 'DOSEN0002',
                'nidn' => '0002023456',
                'name' => 'Ir. Dwi Retno Sari, M.IT.',
                'email' => 'dwi.retno@lecturer.ac.id',
                'password' => Hash::make('DOSEN002'),
                'role' => 'dosen',
                'faculty' => 'Fakultas Komputer',
                'department' => 'Sistem Informasi',
                'phone' => '085234567890',
                'address' => 'Jl. Raya Semarang KM 5',
                'city' => 'Semarang',
                'province' => 'Jawa Tengah',
                'avatar' => null,
                'password_changed_at' => now(),
            ]
        );

        // 3. Dosen - Bisnis Digital
        User::firstOrCreate(
            ['nim' => 'DOSEN0003'],
            [
                'nim' => 'DOSEN0003',
                'nidn' => '0003034567',
                'name' => 'Eka Prasetya, S.E., M.B.A.',
                'email' => 'eka.prasetya@lecturer.ac.id',
                'password' => Hash::make('DOSEN003'),
                'role' => 'dosen',
                'faculty' => 'Fakultas Komputer',
                'department' => 'Bisnis Digital',
                'phone' => '085345678901',
                'address' => 'Jl. Medan No. 200',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
                'avatar' => null,
                'password_changed_at' => now(),
            ]
        );

        // 4. Dosen - Komputasi Akuntansi
        User::firstOrCreate(
            ['nim' => 'DOSEN0004'],
            [
                'nim' => 'DOSEN0004',
                'nidn' => '0004045678',
                'name' => 'Prof. Hadi Sutrisno, M.Comm., Ph.D.',
                'email' => 'hadi.sutrisno@lecturer.ac.id',
                'password' => Hash::make('DOSEN004'),
                'role' => 'dosen',
                'faculty' => 'Fakultas Komputer',
                'department' => 'Komputasi Akuntansi',
                'phone' => '085456789012',
                'address' => 'Jl. Audit No. 300',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'avatar' => null,
                'password_changed_at' => now(),
            ]
        );

        // 5. Dosen - Komputasi Akuntansi
        User::firstOrCreate(
            ['nim' => 'DOSEN0005'],
            [
                'nim' => 'DOSEN0005',
                'nidn' => '0005056789',
                'name' => 'Lina Meilani, S.Ak., M.Sc.',
                'email' => 'lina.meilani@lecturer.ac.id',
                'password' => Hash::make('DOSEN005'),
                'role' => 'dosen',
                'faculty' => 'Fakultas Komputer',
                'department' => 'Komputasi Akuntansi',
                'phone' => '085567890123',
                'address' => 'Jl. Perpajakan No. 400',
                'city' => 'Yogyakarta',
                'province' => 'DI Yogyakarta',
                'avatar' => null,
                'password_changed_at' => now(),
            ]
        );

        // ADMIN - Optional
        User::firstOrCreate(
            ['nim' => 'ADMIN001'],
            [
                'nim' => 'ADMIN001',
                'name' => 'Administrator System',
                'email' => 'admin@system.ac.id',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
                'faculty' => 'Admin',
                'department' => 'System Administration',
                'phone' => '081999999999',
                'address' => 'Server Room',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
                'avatar' => null,
                'password_changed_at' => now(),
            ]
        );

        $this->command->info('✅ Dummy users created successfully!');
        $this->command->info('');
        $this->command->info('👨‍🎓 MAHASISWA CREDENTIALS:');
        $this->command->info('  1. Sistem Informasi     : NIM=232505001, Password=232505001');
        $this->command->info('  2. Bisnis Digital       : NIM=232515001, Password=232515001');
        $this->command->info('  3. Komputasi Akuntansi  : NIM=232525001, Password=232525001');
        $this->command->info('');
        $this->command->info('👨‍🏫 DOSEN CREDENTIALS:');
        $this->command->info('  1. Ahmad Wijaya (NIDN: 0001012345) : Password=DOSEN001');
        $this->command->info('  2. Dwi Retno Sari (NIDN: 0002023456) : Password=DOSEN002');
        $this->command->info('  3. Eka Prasetya (NIDN: 0003034567) : Password=DOSEN003');
        $this->command->info('  4. Hadi Sutrisno (NIDN: 0004045678) : Password=DOSEN004');
        $this->command->info('  5. Lina Meilani (NIDN: 0005056789) : Password=DOSEN005');
        $this->command->info('');
        $this->command->info('🔐 ADMIN CREDENTIALS:');
        $this->command->info('  NIM=ADMIN001, Password=Admin@12345');
    }
}

