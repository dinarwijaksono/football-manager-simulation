<?php

namespace App\Services;

use App\Models\ClubTemplate;
use App\Models\DivisionTemplate;
use Illuminate\Support\Carbon;
use Transliterator;

class GenerateDatabaseService
{
    public function createDivisions()
    {
        $data = [
            [
                'country_id' => 'id_ID',
                'country' => 'indonesia',
                'name' => 'Indonesia Super',
                'level' => 1,
                'number_of_club' => 10,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'country_id' => 'id_ID',
                'country' => 'indonesia',
                'name' => 'Indonesia Liga 2',
                'level' => 2,
                'number_of_club' => 16,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'country_id' => 'ja_JP',
                'country' => 'jepang',
                'name' => 'Jepang 1',
                'level' => 1,
                'number_of_club' => 10,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'country_id' => 'ja_JP',
                'country' => 'jepang',
                'name' => 'Jepang 2',
                'level' => 2,
                'number_of_club' => 16,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DivisionTemplate::insert($data);

        return DivisionTemplate::get();
    }

    public function generateClub(int $divisionId)
    {
        $division = DivisionTemplate::select('country_id', 'country', 'number_of_club')
            ->where('id', $divisionId)
            ->first();

        $clubs = [];
        $faker = fake($division->country_id);

        $transliterator = Transliterator::create('Any-Latin; Latin-ASCII');

        for ($i = 0; $i < $division->number_of_club; $i++) {

            $name = $faker->city();

            $clubs[] = [
                'division_template_id' => $divisionId,
                'name' => $transliterator->transliterate($name),
                'number_of_player' => mt_rand(23, 35),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
        }

        ClubTemplate::insert($clubs);
    }
}
