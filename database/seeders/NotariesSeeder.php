<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class NotariesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $faker = Faker::create('fr_FR');
        DB::table('notaries')->insert([
            [
                'id' => Str::uuid(),
                'full_name' => 'Maître Alain Dupont',
                'office_address' => $faker->address,
                'phone_number' => $faker->phoneNumber,
                'email' => 'alain.dupont@notaire.bj',
                'is_partner' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid(),
                'full_name' => 'Maître Sylvie Martin',
                'office_address' => $faker->address,
                'phone_number' => $faker->phoneNumber,
                'email' => 'sylvie.martin@notaire.bj',
                'is_partner' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
