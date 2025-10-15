<?php

namespace App\Services;

use App\Models\ClubTemplate;
use App\Models\DivisionTemplate;
use App\Repository\ClubRepository;
use App\Repository\DivisionRepository;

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
        $division = DivisionTemplate::select('id', 'country_id', 'country', 'number_of_club')
            ->where('id', $divisionId)
            ->first();

        $clubs = ClubRepository::getClubTemplate($division->id, $division->country_id, $division->number_of_club);

        ClubTemplate::insert($clubs);
    }
}
