<?php

namespace Tests\Feature\Livewire\Component;

use App\Livewire\Component\Sidebar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class SidebarTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(Sidebar::class)
            ->assertStatus(200);
    }
}
