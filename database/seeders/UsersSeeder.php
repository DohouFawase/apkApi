<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $roles = DB::table('roles')->pluck('id', 'name');

        $johnDoeId = Str::uuid();
        $janeSmithId = Str::uuid();
        $adminId = Str::uuid();

        DB::table('users')->insert([
            [
                'id' => $johnDoeId,
                'name' => 'John Doe',
                'lastname' => 'John Doe',
                'email' => 'john.doe@example.com',
                'password' => Hash::make('password'),
                'phone_number' => '97854612',
                'account_status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => $janeSmithId,
                'name' => 'Jane Smith',
                'lastname' => 'John Doe',

                'email' => 'jane.smith@example.com',
                'password' => Hash::make('password'),
                'phone_number' => '96325874',
                'account_status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => $adminId,
                'name' => 'Admin User',
                'lastname' => 'John Doe',

                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'phone_number' => '99887766',
                'account_status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('role_users')->insert([
            ['id' => Str::uuid(), 'user_id' => $johnDoeId, 'role_id' => $roles['user'], 'created_at' => now(), 'updated_at' => now()],
            ['id' => Str::uuid(), 'user_id' => $janeSmithId, 'role_id' => $roles['real_estate_agent_verified'], 'created_at' => now(), 'updated_at' => now()],
            ['id' => Str::uuid(), 'user_id' => $adminId, 'role_id' => $roles['admin'], 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
