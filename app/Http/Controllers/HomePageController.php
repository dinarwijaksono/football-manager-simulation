<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomePageController extends Controller
{
    public function index()
    {
        return view('home-page.index');
    }

    public function setting()
    {
        return view('home-page.setting');
    }

    public function createProfile()
    {
        return view('home-page.create-profile');
    }

    public function selectClub()
    {
        return view('home-page.select-club');
    }
}
