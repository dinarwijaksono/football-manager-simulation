<?php

namespace App\Services;

use App\Models\Club;
use App\Models\Profile;
use App\Models\Standing;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NextDayService
{
    public $profile;

    public function __construct($profileId)
    {
        $this->profile = Profile::find($profileId);
    }

    public function nextDay()
    {
        try {
            DB::beginTransaction();

            $season = date('Y', $this->profile->current_date);

            // create standing
            if ($this->profile->current_date == mktime(0, 0, 0, 1, 2, $season)) {
                self::createStanding();
            }

            $this->profile->update([
                'current_date' => $this->profile->current_date + 24 * 60 * 60,
            ]);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            Log::error('next day failed', [
                'message' => $th->getMessage()
            ]);
        }
    }

    public function createStanding()
    {
        $clubs = DB::table('clubs')
            ->where('profile_id', $this->profile->id)
            ->select('*')
            ->get()
            ->groupBy('division_id')
            ->toArray();

        $season = date('Y', $this->profile->current_date);

        foreach ($clubs as $division => $key) {
            $data = [];
            for ($i = 0; $i < count($key); $i++) {
                $data[] = [
                    'profile_id' => $this->profile->id,
                    'division_id' => $key[$i]->division_id,
                    'club_id' => $key[$i]->id,
                    'season' => $season,
                    'ranking' => 1,
                    'played' => 0,
                    'win' => 0,
                    'draw' => 0,
                    'lost' => 0,
                    'gol_in' => 0,
                    'gol_out' => 0,
                    'gol_difference' => 0,
                    'point' => 0,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ];
            }

            Standing::insert($data);
            $data = [];
        }
    }
}
