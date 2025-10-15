<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function profileDetail()
    {
        $profile = Profile::where('id', session()->get('profile-id'))->first();

        $age = Carbon::create($profile->birt_date)
            ->diffInYears(Carbon::createFromTimestamp($profile->current_date));

        $data['name'] = $profile->name;
        $data['birtDate'] = $profile->birt_date;
        $data['age'] = floor($age);

        return view('profile.profile-detail', $data);
    }
}
