<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Казахстан', 'США', 'Франция', 'Япония'] as $name) {
            if (! Country::where('name', $name)->exists()) {
                Country::factory()->create(['name' => $name]);
            }
        }
    }
}