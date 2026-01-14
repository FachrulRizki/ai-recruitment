<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Test;

class TestSeeder extends Seeder
{
    public function run(): void
    {
        Test::create([
            'name' => 'Tes Demo',
            'slug' => 'tes-demo',
            'duration' => 10,
            'is_active' => true,
        ]);
    }
}
