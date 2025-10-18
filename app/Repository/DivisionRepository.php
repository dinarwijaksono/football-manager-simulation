<?php

namespace App\Repository;

use Carbon\Carbon;

class DivisionRepository
{
    public static function getDivisionTemplate(): array
    {
        return [
            [
                'country_id' => 'id_ID',
                'country' => 'indonesia',
                'name' => 'Indonesia Super',
                'level' => 1,
                'number_of_club' => 8,
                'number_of_promotion' => 0,
                'number_of_degradation' => 3,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'country_id' => 'id_ID',
                'country' => 'indonesia',
                'name' => 'Indonesia Liga 2',
                'level' => 2,
                'number_of_club' => 10,
                'number_of_promotion' => 3,
                'number_of_degradation' => 3,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'country_id' => 'id_ID',
                'country' => 'indonesia',
                'name' => 'Indonesia Liga 3',
                'level' => 3,
                'number_of_club' => 10,
                'number_of_promotion' => 3,
                'number_of_degradation' => 3,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'country_id' => 'id_ID',
                'country' => 'indonesia',
                'name' => 'Indonesia Liga 4',
                'level' => 4,
                'number_of_club' => 10,
                'number_of_promotion' => 3,
                'number_of_degradation' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'country_id' => 'ja_JP',
                'country' => 'jepang',
                'name' => 'Jepang 1',
                'level' => 1,
                'number_of_club' => 8,
                'number_of_promotion' => 0,
                'number_of_degradation' => 3,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'country_id' => 'ja_JP',
                'country' => 'jepang',
                'name' => 'Jepang 2',
                'level' => 2,
                'number_of_club' => 10,
                'number_of_promotion' => 3,
                'number_of_degradation' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];
    }
}
