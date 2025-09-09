<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $roles = [
        ['role_name' => 'admin', 'description' => 'Admin'],
        ['role_name' => 'cashier', 'description' => 'Kasir'],
        ['role_name' => 'chief', 'description' => 'Koki'],
        ['role_name' => 'customer', 'description' => 'Pelanggan'],
    ];

    DB::table('roles')->insert($roles);
    }
}
