<?php

namespace Tests\Feature\Services;

use App\Models\Profile;
use App\Services\CloneDataService;
use App\Services\NextDayService;
use Database\Seeders\ClubTemplateSeeder;
use Database\Seeders\DivisionTemplateSeeder;
use Database\Seeders\ProfileSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class NextDayServiceTest extends TestCase
{
    public $profile;
    public $nextDayService;
    public $cloneDataService;

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(ProfileSeeder::class);
        $this->profile = Profile::first();

        $this->nextDayService = new NextDayService($this->profile->id);
        $this->cloneDataService = app()->make(CloneDataService::class);

        $this->seed(DivisionTemplateSeeder::class);
        $this->seed(ClubTemplateSeeder::class);

        $this->cloneDataService->cloneData($this->profile->id);
    }

    public function test_next_day()
    {
        $this->nextDayService->nextDay($this->profile->id);

        $this->assertDatabaseHas('profiles', [
            'id' => $this->profile->id,
            'current_date' => mktime(0, 0, 0, 1, 2, 2000)
        ]);
    }

    public function test_create_standing()
    {
        $this->nextDayService->createStanding();

        $this->assertDatabaseHas('standings', [
            'profile_id' => $this->profile->id,
            'win' => 0,
            'draw' => 0,
            'lost' => 0,
        ]);
    }
}
