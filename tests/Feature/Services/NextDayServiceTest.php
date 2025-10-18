<?php

namespace Tests\Feature\Services;

use App\Models\Profile;
use App\Services\NextDayService;
use Database\Seeders\ProfileSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class NextDayServiceTest extends TestCase
{
    public $profile;
    public $nextDayService;

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(ProfileSeeder::class);
        $this->profile = Profile::first();

        $this->nextDayService = app()->make(NextDayService::class);
    }

    public function test_next_day()
    {
        $this->nextDayService->nextDay($this->profile->id);

        $this->assertDatabaseHas('profiles', [
            'id' => $this->profile->id,
            'current_date' => mktime(0, 0, 0, 1, 2, 2000)
        ]);
    }
}
