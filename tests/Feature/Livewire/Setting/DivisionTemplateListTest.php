<?php

namespace Tests\Feature\Livewire\Setting;

use App\Livewire\Setting\DivisionTemplateList;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class DivisionTemplateListTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(DivisionTemplateList::class)
            ->assertStatus(200);
    }
}
