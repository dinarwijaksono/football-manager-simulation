<?php

namespace App\Livewire\Competition;

use App\Models\Club;
use App\Models\Division;
use App\Models\Profile;
use Livewire\Component;

class CompetitionList extends Component
{
    public $division;

    public function boot()
    {
        $profile = Profile::where('id', session()->get('profile-id'))->first();
        $club = Club::where('id', $profile->club_job_id)->first();

        $this->division = Division::where('id', $club->division_id)->first();
    }

    public function render()
    {
        return view('livewire.competition.competition-list');
    }
}
