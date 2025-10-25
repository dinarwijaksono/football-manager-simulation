<?php

namespace App\Livewire\Competition;

use App\Models\Profile;
use App\Models\Standing;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CompetitionStanding extends Component
{
    public $competitionId;
    public $profile;

    public $listSeason;
    public $season;
    public $currentSeasonIndex;

    public $standings;

    public function boot()
    {
        $this->profile = Profile::find(session('profile-id'));

        $this->season = Standing::select('season')
            ->where('division_id', $this->competitionId)
            ->where('profile_id', $this->profile->id)
            ->groupBy('season')
            ->get();
    }

    public function mount()
    {
        $this->season = Standing::select('season')
            ->where('division_id', $this->competitionId)
            ->where('profile_id', $this->profile->id)
            ->groupBy('season')
            ->get();

        $this->profile = Profile::find(session('profile-id'));
        $this->currentSeasonIndex = count($this->season) - 1;

        if (!$this->season->isEmpty()) {
            self::showTable();
        }
    }

    public function getListeners()
    {
        return ['refresh' => 'boot'];
    }

    public function showTable()
    {
        $this->standings = DB::table('standings')
            ->join('clubs', 'clubs.id', '=', 'standings.club_id')
            ->select(
                'clubs.id as club_id',
                'clubs.name as club_name',
                'standings.ranking',
                'standings.played',
                'standings.win',
                'standings.draw',
                'standings.lost',
                'standings.gol_in',
                'standings.gol_out',
                'standings.gol_difference',
                'standings.point',
            )
            ->where('standings.profile_id', $this->profile->id)
            ->where('standings.division_id', $this->competitionId)
            ->where('standings.season', $this->season[$this->currentSeasonIndex]->season)
            ->orderBy('standings.ranking')
            ->get();
    }

    public function previousSeason()
    {
        if ($this->currentSeasonIndex == 0) {
            return;
        }

        $this->currentSeasonIndex = $this->currentSeasonIndex - 1;

        self::showTable();
    }

    public function nextSeason()
    {
        if ($this->currentSeasonIndex == (count($this->season) - 1)) {
            return;
        }

        $this->currentSeasonIndex = $this->currentSeasonIndex + 1;

        self::showTable();
    }

    public function render()
    {
        return view('livewire.competition.competition-standing');
    }
}
