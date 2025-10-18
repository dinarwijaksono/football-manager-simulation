<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Services\CloneDataService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomePageController extends Controller
{
    protected $cloneDataService;

    public function __construct(CloneDataService $cloneDataService)
    {
        $this->cloneDataService = $cloneDataService;
    }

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
            'name' => 'required|min:4',
            'birt_date' => 'required'
        ]);

        $profile = Profile::create([
            'name' => $request->name,
            'club_job_id' => NULL,
            'birt_date' => Carbon::make($request->birt_date),
            'current_date' => mktime(0, 0, 0, 1, 1, 2000)
        ]);

        $this->cloneDataService->cloneData($profile->id);

        session()->put('profile-id', $profile->id);
        return redirect('/select-club');
    }

    public function deleteSession()
    {
        session()->forget('profile-id');

        return redirect('/');
    }

    public function selectClub()
    {
        return view('home-page.select-club');
    }

    public function listProfile()
    {
        $data['listProfile'] = Profile::get()
            ->sortByDesc('updated_at');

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
