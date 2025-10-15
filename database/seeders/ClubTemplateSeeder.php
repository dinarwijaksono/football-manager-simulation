<?php

namespace Database\Seeders;

use App\Models\ClubTemplate;
use App\Models\DivisionTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClubTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $division = DivisionTemplate::first();

        ClubTemplate::create([
            'division_template_id' => $division->id,
            'name' => 'test' . mt_rand(1, 9999)
        ]);
    }
}
