<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DivisionTemplate;

class DivisionTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DivisionTemplate::factory()->count(10)->create();
    }
}
