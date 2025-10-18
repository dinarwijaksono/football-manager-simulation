<?php

namespace Tests\Feature\Livewire\Component;

use App\Livewire\Component\ButtonGenerateDatabase;
use App\Repository\DivisionRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class ButtonGenerateDatabaseTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(ButtonGenerateDatabase::class)
            ->assertStatus(200);
    }

    public function test_do_generate_success()
    {
        Livewire::test(ButtonGenerateDatabase::class)
            ->call('doGenerate')
            ->assertDispatched('generate-success');

        $total = DivisionRepository::getDivisionTemplate();
        $this->assertDatabaseCount('division_templates', count($total));
    }
}
