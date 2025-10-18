<?php

namespace App\Livewire\Club;

use App\Models\Profile;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class SelectClub extends Component
{
    public $profile;
    public $listClub;

    public function boot()
    {
        $this->profile = Profile::where('id', session()->get('profile-id'))->first();

        $this->listClub = DB::table('clubs')
            ->join('divisions', 'divisions.id', '=', 'clubs.division_id')
            ->where('clubs.profile_id', $this->profile->id)
            ->select(
                'clubs.*',
                'clubs.name as club_name',
                'divisions.id as division_id',
                'divisions.name as division_name'
            )
            ->get()
            ->sortBy('club_name')
            ->sortBy('division_id')
            ->groupBy('division_name')
            ->toArray();
    }

    public function selectClub(int $clubId)
    {
        Profile::where('id', $this->profile->id)
            ->update([
                'club_job_id' => $clubId
            ]);

        return redirect('/dashboard');
    }

    public function render()
    {
        return view('livewire.club.select-club');
    }
}
