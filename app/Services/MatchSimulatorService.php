<?php

namespace App\Services;

class MatchSimulatorService
{
    public function simulate($home, $away): array
    {
        $events = [];
        $homeGoal = 0;
        $awayGoal = 0;

        for ($minute = mt_rand(1, 7); $minute < 90; $minute += mt_rand(1, 7)) {

            $homeGoalChange = self::calculateGoalChange($home, $away);
            $awayGoalChange = self::calculateGoalChange($away, $home);

            $homePossession = self::calculatePossession($home, $away);

            $random = mt_rand(0, 100);

            if ($random < 15) {
                // tidak ada event

                $events[] = [
                    "minute" => $minute,
                    "text" => "Permainan berjalan, bola bergulir di tengah lapangan.",
                    "home_goal" => $homeGoal,
                    "away_goal" => $awayGoal
                ];
            } else if ($random < ($homePossession + 15)) {
                // home menyerang

                $r = mt_rand(0, 100);
                if ($r < $homeGoalChange) {
                    // peluang berhasil
                    $name = $home['name'];
                    $homeGoal += 1;

                    $events[] = [
                        "minute" => $minute,
                        "text" => "$name berhasil mencetak gol berkat tendangan andi",
                        "home_goal" => $homeGoal,
                        "away_goal" => $awayGoal
                    ];
                } else {
                    // peluang terbuang / gagal
                    $name = $home['name'];

                    $events[] = [
                        "minute" => $minute,
                        "text" => "$name gagal mencetak gol",
                        "home_goal" => $homeGoal,
                        "away_goal" => $awayGoal
                    ];
                }
            } else {
                // away menyerang

                $r = mt_rand(0, 100);
                if ($r < $awayGoalChange) {
                    // peluang berhasil
                    $name = $away['name'];
                    $awayGoal += 1;

                    $events[] = [
                        "minute" => $minute,
                        "text" => "$name berhasil mencetak gol berkat tendangan andi",
                        "home_goal" => $homeGoal,
                        "away_goal" => $awayGoal
                    ];
                } else {
                    // peluang terbuang / gagal
                    $name = $away['name'];

                    $events[] = [
                        "minute" => $minute,
                        "text" => "$name gagal mencetak gol",
                        "home_goal" => $homeGoal,
                        "away_goal" => $awayGoal
                    ];
                }
            }
        }

        return $events;
    }

    public function calculateGoalChange($team, $opponent): float
    {
        return $team['attack'] / ($team['attack'] + $opponent['defense']) * 100;
    }

    public function calculatePossession($team, $opponent): float
    {
        return $team['midfield'] / ($team['midfield'] + $opponent['midfield']) * 85;
    }
}
