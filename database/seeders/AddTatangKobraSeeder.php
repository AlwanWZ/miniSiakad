<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AddTatangKobraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create user Tatang Kobra
        $user = User::firstOrCreate(
            ['nim' => '212511011'],
            [
                'nim' => '212511011',
                'name' => 'Tatang Kobra',
                'email' => 'tatang.kobra@student.ac.id',
                'password' => Hash::make('212511011'),
                'role' => 'mahasiswa',
                'faculty' => 'Fakultas Komputer',
                'department' => 'Sistem Informasi',
                'phone' => '081234567890',
                'address' => 'Jl. Pendidikan No. 123',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
                'avatar' => null,
                'password_changed_at' => now(),
            ]
        );

        $this->command->info('✅ Tatang Kobra user created successfully!');
        $this->command->info('');
        $this->command->info('👨‍🎓 USER CREDENTIALS:');
        $this->command->info('  NIM: 212511011');
        $this->command->info('  Password: 212511011');
        $this->command->info('  Nama: Tatang Kobra');
        $this->command->info('  Semester: 1');
        $this->command->info('  Departemen: Sistem Informasi');
        $this->command->info('  Email: tatang.kobra@student.ac.id');
        $this->command->info('');
        $this->command->info('📚 MATA KULIAH SEMESTER 1:');
        $this->command->info('  Belum ada (Silakan ambil matakuliah semester 1)');
    }
}
