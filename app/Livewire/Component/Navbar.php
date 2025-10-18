<?php

namespace App\Livewire\Component;

use App\Models\Club;
use App\Models\Profile;
use Livewire\Component;

class Navbar extends Component
{
    public $profileName;
    public $currentDate;
    public $clubName = NULL;
    public $clubId;

    public function boot()
    {
        $profile = Profile::where('id', session()->get('profile-id'))->first();

        $this->profileName = $profile->name;
        $this->currentDate = date('j F', $profile->current_date);

        if (!is_null($profile->club_job_id)) {
            $club = Club::where('id', $profile->club_job_id)->first();

            $this->clubName = $club->name;
            $this->clubId = $club->id;
        }
    }

    public function render()
    {
        return view('livewire.component.navbar');
    }
}
