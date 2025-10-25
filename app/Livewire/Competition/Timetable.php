<?php

namespace App\Livewire\Competition;

use App\Models\MatchSchedule;
use App\Models\Profile;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Timetable extends Component
{
    public $profileId;

    public $competitionId;
    public $seasons;
    public $currentIndexSeason;

    public $matchSchedule;
    public $myClubId;

    public function mount()
    {
        $this->profileId = session()->get('profile-id');
        $this->myClubId = Profile::select('club_job_id')->where('id', $this->profileId)->first()->club_job_id;

        $this->seasons = MatchSchedule::select('season')
            ->where('profile_id', $this->profileId)
            ->where('division_id', $this->competitionId)
            ->orderByDesc('season')
            ->groupBy('season')
            ->get();

        $this->currentIndexSeason = 0;

        if (!$this->seasons->isEmpty()) {
            self::getMatchSchedule($this->seasons[0]->season);
        }
    }

    public function boot()
    {
        $this->profileId = session()->get('profile-id');
        $this->myClubId = Profile::select('club_job_id')->where('id', $this->profileId)->first()->club_job_id;

        $this->seasons = MatchSchedule::select('season')
            ->where('profile_id', $this->profileId)
            ->where('division_id', $this->competitionId)
            ->orderByDesc('season')
            ->groupBy('season')
            ->get();
    }

    public function getMatchSchedule($season)
    {
        $this->matchSchedule = DB::table('match_schedules')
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
            ->where('match_schedules.profile_id', $this->profileId)
            ->where('match_schedules.season', $season)
            ->where('match_schedules.division_id', $this->competitionId)
            ->get()
            ->groupBy("period")
            ->toArray();
    }

    public function previousSeason()
    {
        if ($this->currentIndexSeason == (count($this->seasons) - 1)) {
            return;
        }

        $this->currentIndexSeason += 1;

        self::getMatchSchedule($this->seasons[$this->currentIndexSeason]->season);
    }

    public function nextSeason()
    {
        if ($this->currentIndexSeason == 0) {
            return;
        }

        $this->currentIndexSeason -= 1;

        self::getMatchSchedule($this->seasons[$this->currentIndexSeason]->season);
    }

    public function render()
    {
        return view('livewire.competition.timetable');
    }
}
