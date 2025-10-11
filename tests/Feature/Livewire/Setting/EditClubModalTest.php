<?php

namespace Tests\Feature\Livewire\Setting;

use App\Livewire\Setting\EditClubModal;
use Database\Seeders\DivisionTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EditClubModalTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(EditClubModal::class)
            ->assertStatus(200);
    }
}
