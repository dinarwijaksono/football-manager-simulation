<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompetitionController extends Controller
{
    public function competition()
    {
        return view('competition.competition');
    }

    public function detailCompetition(int $competitionId)
    {
        return view('competition.detail-competition');
    }

    public function standing(int $competitionId)
    {
        return view('competition.standing');
    }
}
