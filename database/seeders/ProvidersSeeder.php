<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class ProvidersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $faker = Faker::create('fr_FR');
        $serviceTypes = DB::table('service_types')->pluck('id', 'name');

        $provider1Id = Str::uuid();
        $provider2Id = Str::uuid();

        DB::table('providers')->insert([
            [
                'id' => $provider1Id,
                'company_name' => 'Alpha Maçonnerie',
                'contact' => $faker->phoneNumber,
                'address' => $faker->address,
                'is_verified' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => $provider2Id,
                'company_name' => 'Bêta Plomberie',
                'contact' => $faker->phoneNumber,
                'address' => $faker->address,
                'is_verified' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('provider_services')->insert([
            ['id' => Str::uuid(), 'provider_id' => $provider1Id, 'service_type_id' => $serviceTypes['Maçonnerie'], 'created_at' => now(), 'updated_at' => now()],
            ['id' => Str::uuid(), 'provider_id' => $provider2Id, 'service_type_id' => $serviceTypes['Plomberie'], 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
