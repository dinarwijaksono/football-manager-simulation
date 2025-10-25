<?php

namespace App\Livewire\Timetable;

use App\Models\Profile;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Timetable extends Component
{
    public $profile;

    public $timetable;

    public function boot()
    {
        $this->profile = Profile::find(session('profile-id'));

        $season = date('Y', $this->profile->current_date);

        $this->timetable = DB::table('match_schedules')
            ->join('divisions', 'divisions.id', '=', 'match_schedules.division_id')
            ->join('clubs as home_club', 'home_club.id', '=', 'match_schedules.home_club_id')
            ->join('clubs as away_club', 'away_club.id', '=', 'match_schedules.away_club_id')
            ->select(
                'divisions.id as division_id',
                'divisions.name as division_name',
                'match_schedules.period',
                'match_schedules.id as match_id',
                'match_schedules.match_date',
                'match_schedules.type',
                'match_schedules.season',
                'home_club.id as home_club_id',
                'home_club.name as home_club_name',
                'match_schedules.home_score',
                'away_club.id as away_club_id',
                'away_club.name as away_club_name',
                'match_schedules.away_score'
            )
            ->where('match_schedules.profile_id', $this->profile->id)
            ->where('match_schedules.season', $season)
            ->where('away_club_id', $this->profile->club_job_id)
            ->orWhere('home_club_id', $this->profile->club_job_id)
            ->get()
            ->groupBy("period")
            ->toArray();
    }

    public function render()
    {
        return view('livewire.timetable.timetable');
    }
}
