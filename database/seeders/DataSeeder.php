<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class DataSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        for ($i = 1; $i <= 10; $i++) {
            DB::table('data')->insert([
                'user_id' => $faker->numberBetween(1, 10), // random user_id
                'title' => $faker->sentence(3),           // judul random
                'description' => $faker->text(100),       // deskripsi random
                'value' => $faker->randomFloat(2, 1000, 100000), // angka random 1000 - 100000
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
