<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClubController extends Controller
{
    public function detailClub(int $clubId)
    {
        return view('club.detail-club');
    }

    public function timetable(int $clubId)
    {
        return view('club.timetable-club');
    }

    public function history(int $clubId)
    {
        return view('club.club-history');
    }
}
