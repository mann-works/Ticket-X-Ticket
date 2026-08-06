<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        $permissions = [
            'tambah-user',
            'edit-user',
            'hapus-user',
            'lihat-user',

            'tambah-event',
            'edit-event',
            'hapus-event',
            'lihat-event',

            'tambah-category',
            'edit-category',
            'hapus-category',
            'lihat-category',

            'tambah-ads',
            'edit-ads',
            'hapus-ads',
            'lihat-ads',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        $admin = Role::create(['name' => 'admin']);
        $organizer = Role::create(['name' => 'organizer']);
        $attendant = Role::create(['name' => 'attendant']);

        $admin->givePermissionTo(Permission::all());
        $organizer->givePermissionTo(['tambah-event']);
        $organizer->givePermissionTo(['edit-event']);
        $organizer->givePermissionTo(['hapus-event']);
        $organizer->givePermissionTo(['lihat-event']);

        $attendant->givePermissionTo(['lihat-event', 'lihat-category', 'lihat-ads']);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'current_role_id' => '1'
        ]);
        $admin->assignRole('admin');
        $admin->assignRole('organizer');

        $lazyOrg = User::create([
            'name' => 'Lazy Org',
            'email' => 'lazy@org.com',
            'password' => bcrypt('password'),
            'current_role_id' => '2'
        ]);
        $lazyOrg->assignRole('organizer');
        $lazyOrg->assignRole('attendant');
    }
}
