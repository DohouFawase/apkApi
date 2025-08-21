<?php

// database/seeders/RolesSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->insert([
            ['id' => Str::uuid(), 'name' => 'user'],
            ['id' => Str::uuid(), 'name' => 'real_estate_agent_pending'],
            ['id' => Str::uuid(), 'name' => 'real_estate_agent_verified'],
            ['id' => Str::uuid(), 'name' => 'admin'],
            ['id' => Str::uuid(), 'name' => 'super_admin'],
        ]);
    }
}