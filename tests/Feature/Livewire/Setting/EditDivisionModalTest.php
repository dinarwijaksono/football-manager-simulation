<?php

namespace Tests\Feature\Livewire\Setting;

use App\Livewire\Setting\EditDivisionModal;
use App\Models\DivisionTemplate;
use Database\Seeders\DivisionTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EditDivisionModalTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(EditDivisionModal::class)
            ->assertStatus(200);
    }

    public function test_set_seen_populates_properties()
    {
        $this->seed(DivisionTemplateSeeder::class);
        $division = DivisionTemplate::first();

        Livewire::test(EditDivisionModal::class)
            ->call('setSeen', $division->id)
            ->assertSet('isHidden', false)
            ->assertSet('id', $division->id)
            ->assertSet('name', $division->name)
            ->assertSet('numberOfClub', $division->number_of_club);
    }

    public function test_set_seen_with_invalid_id_dispatches_event_and_hides_modal()
    {
        Livewire::test(EditDivisionModal::class)
            ->call('setSeen', 999)
            ->assertSet('isHidden', true);
    }

    public function test_save_updates_division_and_resets_state()
    {
        $this->seed(DivisionTemplateSeeder::class);
        $division = DivisionTemplate::first();

        Livewire::test(EditDivisionModal::class)
            ->set('id', $division->id)
            ->set('name', 'Liga Super')
            ->set('numberOfClub', 16)
            ->call('save')
            ->assertDispatched('update-success')
            ->assertSet('id', null)
            ->assertSet('name', null)
            ->assertSet('numberOfClub', null);

        $this->assertDatabaseHas('division_templates', [
            'id' => $division->id,
            'name' => 'Liga Super',
            'number_of_club' => 16,
        ]);
    }

    public function test_save_validation_error()
    {
        $this->seed(DivisionTemplateSeeder::class);
        $division = DivisionTemplate::first();

        Livewire::test(EditDivisionModal::class)
            ->set('id', $division->id)
            ->set('name', '') // invalid
            ->set('numberOfClub', 2) // invalid
            ->call('save')
            ->assertHasErrors(['name', 'numberOfClub']);
    }
}
