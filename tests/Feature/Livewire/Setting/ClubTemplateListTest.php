<?php

namespace Tests\Feature\Livewire\Setting;

use App\Livewire\Setting\ClubTemplateList;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class ClubTemplateListTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(ClubTemplateList::class)
            ->assertStatus(200);
    }
}
