<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil role admin
        $adminRoleId = DB::table('roles')
            ->where('name', 'admin')
            ->value('id');

        DB::table('users')->insert([
            'name'       => 'Administrator',
            'email'      => 'admin@koperasi.id',
            'password'   => Hash::make('admin123'),
            'role_id'    => $adminRoleId,
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);
    }
}
