<?php

namespace App\Services;

use App\Models\ClubTemplate;
use App\Models\DivisionTemplate;
use App\Repository\DivisionRepository;
use Illuminate\Support\Carbon;
use Transliterator;

class GenerateDatabaseService
{
    public function createDivisions()
    {
        $data = DivisionRepository::getDivisionTemplate();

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
