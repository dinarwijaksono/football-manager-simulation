<?php

namespace App\Services;

use App\Models\Profile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NextDayService
{
    public function nextDay(int $profileId)
    {
        try {
            DB::beginTransaction();

            $profile = Profile::find($profileId);
            $profile->update([
                'current_date' => $profile->current_date + 24 * 60 * 60,
            ]);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            Log::error('next day failed', [
                'message' => $th->getMessage()
            ]);
        }
    }
}
