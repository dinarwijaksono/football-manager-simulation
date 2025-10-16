<?php

namespace App\Services;

use App\Models\Club;
use App\Models\Division;
use App\Models\DivisionTemplate;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CloneDataService
{
    public function cloneData(int $profileId)
    {
        try {
            DB::beginTransaction();

            self::cloneDivision($profileId);
            self::cloneClub($profileId);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            Log::error('clone data failed', [
                'message' => $th->getMessage()
            ]);
        }
    }

    public function cloneDivision(int $profileId)
    {
        $data = [];

        $divisionTemplate = DivisionTemplate::get();
        foreach ($divisionTemplate as $div) {
            $data[] = [
                'profile_id' => $profileId,
                'name' => $div->name,
                'country_id' => $div->country_id,
                'country' => $div->country,
                'level' => $div->level,
                'number_of_promotion' => $div->number_of_promotion,
                'number_of_degradation' => $div->number_of_degradation,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        Division::insert($data);
    }

    public function cloneClub(int $profileId)
    {
        $data = [];
        $division = Division::get();

        $clubTemplate = DB::table('club_templates')
            ->join('division_templates', 'division_templates.id', '=', 'club_templates.division_template_id')
            ->select('division_templates.country', 'division_templates.level', 'club_templates.name as club_name')
            ->get();
        foreach ($clubTemplate as $club) {
            $div = $division->where('country', $club->country)
                ->where('level', $club->level)
                ->first();

            $data[] = [
                'profile_id' => $profileId,
                'division_id' => $div->id,
                'name' => $club->club_name,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        Club::insert($data);
    }
}
