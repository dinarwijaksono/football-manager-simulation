<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClubController extends Controller
{
    public function info(int $clubId)
    {
        $data['club'] = DB::table('clubs')
            ->join('divisions', 'divisions.id', '=', 'clubs.division_id')
            ->select(
                'clubs.id as club_id',
                'clubs.name as club_name',
                'divisions.name as division_name',
                'divisions.country as division_country'
            )
            ->where('clubs.id', $clubId)
            ->first();

        return view('club.club-info', $data);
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
