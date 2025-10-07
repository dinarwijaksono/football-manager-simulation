<?php

namespace Tests\Feature\Livewire\Setting;

use App\Livewire\Setting\EditDivisionModal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class EditDivisionModalTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(EditDivisionModal::class)
            ->assertStatus(200);
    }
}
