<?php

namespace App\Http\Controllers;

use App\Models\Profile;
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

    public function storeProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|min:4'
        ]);

        $profile = Profile::create([
            'name' => $request->name,
            'club_id' => NULL
        ]);

        session()->put('profile-id', $profile->id);

        return redirect('/select-club');
    }

    public function deleteSession(Request $request)
    {
        $request->session()->forget('profile-id');

        return back();
    }

    public function selectClub()
    {
        return view('home-page.select-club');
    }

    public function listProfile()
    {
        $data['listProfile'] = Profile::get()
            ->sortByDesc('created_at');

        return view('home-page.list-profile', $data);
    }

    public function continueGame(int $profileId)
    {
        session()->put('profile-id', $profileId);

        return redirect('/dashboard');
    }

    public function deleteProfile(int $profileId)
    {
        session()->forget('profile-id');

        Profile::where('id', $profileId)->delete();

        return redirect('/list-profile');
    }
}
