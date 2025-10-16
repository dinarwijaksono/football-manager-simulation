<?php

namespace App\Services;

use App\Models\Division;
use App\Models\DivisionTemplate;
use Illuminate\Support\Carbon;

class CloneDataService
{
    public function cloneDivision(int $profileId)
    {
        $data = [];

        $divisionTemplate = DivisionTemplate::get();
        foreach ($divisionTemplate as $div) {
            $data[] = [
                'profile_id' => $profileId,
                'name' => $div->name,
                'country_id' => $div->country_id,
                'country' => $div->country,
                'level' => $div->level,
                'number_of_promotion' => $div->number_of_promotion,
                'number_of_degradation' => $div->number_of_degradation,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        Division::insert($data);
    }
}
