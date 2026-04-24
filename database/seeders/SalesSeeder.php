<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sale;
use App\Models\Supplier;
use Faker\Factory as Faker;

class SalesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $supplierIds = Supplier::pluck('id')->toArray();

        for ($i = 0; $i < 200; $i++) {
            Sale::create([
                'supplier_id' => $faker->randomElement($supplierIds),
                'total' => $faker->numberBetween(100, 10000),
            ]);
        }
    }
}
