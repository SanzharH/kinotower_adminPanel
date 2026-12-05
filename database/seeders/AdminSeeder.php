<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (! Admin::where('email', 'admin@kinotower.test')->exists()) {
            Admin::factory()->create([
                'name' => 'Kinotower Admin',
                'email' => 'admin@kinotower.test',
                'password' => 'password',
            ]);
        }
    }
}
