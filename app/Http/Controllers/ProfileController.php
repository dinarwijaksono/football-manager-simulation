<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function detailProfile()
    {
        $profile = Profile::where('id', session()->get('profile-id'))->first();

        $data['name'] = $profile->name;

        return view('profile.detail-profile', $data);
    }
}
