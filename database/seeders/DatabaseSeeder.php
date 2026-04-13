<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Database\Seeders\RolesAndPermissionsSeeder; // Dipanggil oleh $this->call()

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Panggil Seeder Role dan Permission
        $this->call([
            RolesAndPermissionsSeeder::class,
        ]);

        // 2. --- Logic Tambahan untuk User Default ---

        // Periksa dan buat user admin jika RolesAndPermissionsSeeder tidak membuatnya (atau untuk memastikan role terpasang)
        if (!User::where('email', 'adminpuspem123@gmail.com')->exists()) {
            $adminUser = User::create([
                'name' => 'Super Admin',
                'email' => 'adminpuspem123@mail.com',
                'password' => Hash::make('admin123'),
            ]);
            $adminUser->assignRole('admin');
        } else {
             // Penting: Jika user sudah ada tapi role-nya belum terpasang (misal, database lama)
             $user = User::where('email', 'adminpuspem123@gmail.com')->first();
             $user->assignRole('admin');
        }
    }
}
