<?php

namespace Tests\Feature\Livewire\Competition;

use App\Livewire\Competition\CompetitionList;
use App\Models\Club;
use App\Models\Division;
use App\Models\Profile;
use App\Services\CloneDataService;
use Database\Seeders\ClubTemplateSeeder;
use Database\Seeders\DivisionTemplateSeeder;
use Database\Seeders\ProfileSeeder;
use Livewire\Livewire;
use Tests\TestCase;

class CompetitionListTest extends TestCase
{
    public $profile;

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(DivisionTemplateSeeder::class);
        $this->seed(ClubTemplateSeeder::class);

        $this->seed(ProfileSeeder::class);
        $service = app()->make(CloneDataService::class);

        $this->profile = Profile::first();
        $service->cloneData($this->profile->id);

        $club = Club::first();
        $this->profile->update([
            'club_job_id' => $club->id
        ]);

        session()->put('profile-id', $this->profile->id);
    }

    public function test_renders_successfully()
    {
        Livewire::test(CompetitionList::class)
            ->assertStatus(200)
            ->assertViewIs('livewire.competition.competition-list');
    }
}
