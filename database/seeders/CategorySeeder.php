<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Боевик', 'Драма', 'Комедия', 'Фантастика'] as $name) {
            if (! Category::where('name', $name)->exists()) {
                Category::factory()->create([
                    'name' => $name,
                    'parent_id' => null,
                ]);
            }
        }
    }
}
