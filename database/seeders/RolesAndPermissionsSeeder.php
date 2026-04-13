<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User; // Pastikan model User diimport

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Buat Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        // 2. Buat Permission
        Permission::firstOrCreate(['name' => 'access admin dashboard']);
        Permission::firstOrCreate(['name' => 'create reservation']);
        Permission::firstOrCreate(['name' => 'view reservation status']);

        // 3. Berikan permission ke role
        $adminRole->givePermissionTo('access admin dashboard');
        $adminRole->givePermissionTo('create reservation');
        $adminRole->givePermissionTo('view reservation status');

        $userRole->givePermissionTo('create reservation');
        $userRole->givePermissionTo('view reservation status');


        // 4. Berikan Role ke User Default
        // Logika pembuatan user sudah ditangani di DatabaseSeeder.php,
        // tapi kita bisa memastikan pembuatan dan pemberian role di sini juga
        $firstAdmin = User::firstOrCreate(
            ['email' => 'adminpuspem123@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('admin123'),
            ]
        );
        // Pastikan role diberikan (assignRole() akan mencegah duplikasi)
        $firstAdmin->assignRole('admin');
    }
}
