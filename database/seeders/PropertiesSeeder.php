<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class PropertiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        // Crée une instance de Faker pour générer des données aléatoires
        $faker = Faker::create('fr_FR');

        // Récupère l'ID de l'agent immobilier créé dans le UsersSeeder
        $agentId = DB::table('users')->where('email', 'jane.smith@example.com')->first()->id;

        for ($i = 0; $i < 5; $i++) {
            $parcelId = Str::uuid();
            DB::table('properties')->insert([
                'id' => $parcelId,
                'title' => 'Parcelle viabilisée à ' . $faker->city,
                'description' => $faker->paragraph(2),
                'price' => $faker->numberBetween(1000000, 5000000),
                'for_sale' => true,
                'for_rent' => false,
                'rent_periodicity' => null,
                'status' => 'available',
                'owner_id' => $agentId,
                'full_address' => $faker->address,
                'gps_coordinates' => json_encode(['lat' => $faker->latitude, 'lng' => $faker->longitude]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('parcel_details')->insert([
                'id' => Str::uuid(),
                'property_id' => $parcelId,
                'area_sqm' => $faker->numberBetween(200, 500),
                'land_title_number' => 'TF-' . $faker->randomNumber(6),
                'land_title_date' => $faker->date(),
                'approved_lot_plan' => $faker->boolean,
                'boundary_markers_exist' => $faker->boolean,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

         // --- Génération de 5 Appartements (à louer et à vendre) ---
         for ($i = 0; $i < 5; $i++) {
            $isForSale = $faker->boolean;
            $apartmentId = Str::uuid();

            DB::table('properties')->insert([
                'id' => $apartmentId,
                'title' => 'Appartement ' . $faker->numberBetween(1, 4) . ' chambres à ' . $faker->city,
                'description' => $faker->paragraph(2),
                'price' => $isForSale ? $faker->numberBetween(10000000, 50000000) : $faker->numberBetween(50000, 250000),
                'for_sale' => $isForSale,
                'for_rent' => !$isForSale,
                'rent_periodicity' => !$isForSale ? 'par mois' : null,
                'status' => 'available',
                'owner_id' => $agentId,
                'full_address' => $faker->address,
                'gps_coordinates' => json_encode(['lat' => $faker->latitude, 'lng' => $faker->longitude]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('housing_details')->insert([
                'id' => Str::uuid(),
                'property_id' => $apartmentId,
                'bedrooms' => $faker->numberBetween(1, 4),
                'bathrooms' => $faker->numberBetween(1, 3),
                'furnished' => $faker->boolean,
                'amenities' => json_encode($faker->randomElements(['Climatisation', 'WIFI', 'Chauffe-eau', 'Parking', 'Jardin'], $faker->numberBetween(1, 3))),
                'security_deposit' => $faker->numberBetween(100000, 500000),
                'agency_fees' => $faker->numberBetween(10000, 50000),
                'utilities_included' => $faker->boolean,
                'min_lease_months' => $faker->numberBetween(6, 24),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        for ($j = 0; $j < $faker->numberBetween(1, 3); $j++) {
            DB::table('property_photos')->insert([
                'id' => Str::uuid(),
                'property_id' => $apartmentId,
                'url' => 'https://placehold.co/600x400/D1D5DB/1F2937?text=Appartement-' . ($i + 1) . '-Photo-' . ($j + 1),
                'is_primary' => $j === 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
