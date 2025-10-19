<?php

namespace App\Repository;

use Illuminate\Support\Facades\Storage;

class MatchScheduleRepository
{
    public static function getSchedule(int $format): array
    {
        $storage = Storage::disk('data');

        if ($format == 8) {
            $file  = $storage->get('8-team-league-schedule.csv');
        }

        if ($format == 10) {
            $file  = $storage->get('10-team-league-schedule.csv');
        }

        $lines = preg_split('/\r\n?|\n/', trim($file));
        $data = [];
        for ($i = 0; $i < count($lines); $i++) {
            $array = explode(',', $lines[$i]);
            $data[] = [
                'number_date' => $array[0],
                'home_index' => $array[1],
                'away_index' => $array[2],
            ];
        }

        return $data;
    }
}
