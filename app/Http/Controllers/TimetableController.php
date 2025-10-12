<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function index()
    {
        return view('timetable.timetable');
    }

    public function matchResult($id)
    {
        return view('timetable.match-result');
    }
}
