<?php

namespace Tests\Feature\Livewire\Setting;

use App\Livewire\Club\SelectClub;
use App\Models\Profile;
use Database\Seeders\ProfileSeeder;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class SelectClubTest extends TestCase
{
    public $profile;

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(ProfileSeeder::class);
        $this->profile = Profile::first();

        session()->put('profile-id', $this->profile->id);
    }

    public function test_renders_successfully()
    {
        Livewire::test(SelectClub::class)
            ->assertStatus(200);
    }
}
