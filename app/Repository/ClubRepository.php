<?php

namespace App\Repository;

use Carbon\Carbon;
use Transliterator;

class ClubRepository
{
    public static function getClubTemplate(int $divisionId, string $countryId, int $numberOfClub): array
    {
        $faker = fake($countryId);
        $transliterator = Transliterator::create('Any-Latin; Latin-ASCII');

        $clubs = [];
        for ($i = 0; $i < $numberOfClub; $i++) {

            $name = $faker->city();
            $clubs[] = [
                'division_template_id' => $divisionId,
                'name' => $transliterator->transliterate($name),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
        }

        return $clubs;
    }
}
