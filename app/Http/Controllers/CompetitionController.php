<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\Http\Request;

class CompetitionController extends Controller
{
    public function competition()
    {
        return view('competition.competition');
    }

    public function competitionInfo(int $competitionId)
    {
        $data['competitionId'] = $competitionId;
        $data['competition'] = Division::find($competitionId);

        return view('competition.competition-info', $data);
    }

    public function standing(int $competitionId)
    {
        $data['competitionId'] = $competitionId;
        $data['competition'] = Division::find($competitionId);

        return view('competition.competition-standing', $data);
    }

    public function timetable(int $competitionId)
    {
        $data['competitionId'] = $competitionId;
        $data['competition'] = Division::find($competitionId);

        return view('competition.competition-timetable', $data);
    }
}
