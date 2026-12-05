<?php

namespace Database\Seeders;

use App\Models\Gender;
use Illuminate\Database\Seeder;

class GenderSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Мужской', 'Женский'] as $name) {
            if (! Gender::where('name', $name)->exists()) {
                Gender::factory()->create(['name' => $name]);
            }
        }
    }
}
