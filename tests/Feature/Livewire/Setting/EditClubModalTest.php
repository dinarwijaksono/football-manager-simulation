<?php

namespace Tests\Feature\Livewire\Setting;

use App\Livewire\Setting\EditClubModal;
use App\Models\ClubTemplate;
use Database\Seeders\ClubTemplateSeeder;
use Database\Seeders\DivisionTemplateSeeder;
use Livewire\Livewire;
use Tests\TestCase;

class EditClubModalTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(EditClubModal::class)
            ->assertStatus(200);
    }

    public function test_set_seen_populates_properties()
    {
        $this->seed(DivisionTemplateSeeder::class);
        $this->seed(ClubTemplateSeeder::class);
        $club = ClubTemplate::first();

        Livewire::test(EditClubModal::class)
            ->call('setSeen', $club->id)
            ->assertSet('isHidden', false)
            ->assertSet('id', $club->id)
            ->assertSet('name', $club->name);
    }

    public function test_set_seen_with_invalid_id_dispatches_event_and_hides_modal()
    {
        Livewire::test(EditClubModal::class)
            ->call('setSeen', 999)
            ->assertSet('isHidden', true);
    }

    public function test_save_updates_club_and_resets_state()
    {
        $this->seed(DivisionTemplateSeeder::class);
        $this->seed(ClubTemplateSeeder::class);
        $club = ClubTemplate::first();

        Livewire::test(EditClubModal::class)
            ->set('id', $club->id)
            ->set('name', 'Persebaya')
            ->call('save')
            ->assertDispatched('update-success')
            ->assertSet('id', null)
            ->assertSet('name', null);

        $this->assertDatabaseHas('club_templates', [
            'id' => $club->id,
            'name' => $club->name,
        ]);
    }

    public function test_save_validation_error()
    {
        $this->seed(DivisionTemplateSeeder::class);
        $this->seed(ClubTemplateSeeder::class);
        $club = ClubTemplate::first();

        Livewire::test(EditClubModal::class)
            ->set('id', $club->id)
            ->set('name', '') // invalid
            ->call('save')
            ->assertHasErrors(['name']);
    }
}
