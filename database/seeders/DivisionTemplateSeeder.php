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
        DivisionTemplate::create([
            'country_id' => 'id_ID',
            'country' => 'indonesia',
            'name' => 'Indonesia Super',
            'level' => 1,
            'number_of_club' => 10,
            'number_of_promotion' => 0,
            'number_of_degradation' => 3
        ]);

        DivisionTemplate::create([
            'country_id' => 'id_ID',
            'country' => 'indonesia',
            'name' => 'Indonesia Liga 2',
            'level' => 1,
            'number_of_club' => 10,
            'number_of_promotion' => 3,
            'number_of_degradation' => 0
        ]);
    }
}
