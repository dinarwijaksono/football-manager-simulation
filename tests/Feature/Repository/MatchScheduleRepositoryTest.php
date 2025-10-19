<?php

namespace Tests\Feature\Repository;

use App\Repository\MatchScheduleRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MatchScheduleRepositoryTest extends TestCase
{
    public function test_get_schedule_8_team()
    {
        $response = MatchScheduleRepository::getSchedule(8);

        $this->assertIsArray($response);
        $this->assertEquals(56, count($response));
    }

    public function test_get_schedule_10_team()
    {
        $response = MatchScheduleRepository::getSchedule(10);

        $this->assertIsArray($response);
        $this->assertEquals(90, count($response));
    }
}
