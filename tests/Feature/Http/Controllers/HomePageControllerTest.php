<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Profile;
use Database\Seeders\ProfileSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageControllerTest extends TestCase
{
    public function test_index_page_can_be_rendered()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_setting_page_can_be_rendered()
    {
        $response = $this->get('/setting');
        $response->assertStatus(200);
    }

    public function test_create_profile_page_can_be_rendered()
    {
        $response = $this->get('/create-profile');
        $response->assertStatus(200);
    }

    public function test_store_profile_validation_error()
    {
        $response = $this->post('/store-profile', [
            'name' => '',
            'birt_date' => '',
        ]);
        $response->assertSessionHasErrors(['name', 'birt_date']);
    }

    public function test_store_profile_success()
    {
        $response = $this->post('/store-profile', [
            'name' => 'test',
            'birt_date' => '2000-01-01',
        ]);
        $response->assertRedirect('/select-club');
        $this->assertDatabaseHas('profiles', [
            'name' => 'test',
        ]);
        $this->assertNotNull(session('profile-id'));
    }

    public function test_delete_session()
    {
        $this->seed(ProfileSeeder::class);
        $profile = Profile::first();

        session()->put('profile-id', $profile->id);
        $response = $this->delete('/delete-session');

        $response->assertRedirect('/');
        $this->assertNull(session('profile-id'));
    }

    public function test_select_club_page_can_be_rendered()
    {
        $this->seed(ProfileSeeder::class);
        $profile = Profile::first();
        session()->put('profile-id', $profile->id);

        $response = $this->get('/select-club');
        $response->assertStatus(200);
    }

    public function test_list_profile_page_can_be_rendered()
    {
        $this->seed(ProfileSeeder::class);
        $profile = Profile::first();

        $response = $this->get('/list-profile');
        $response->assertStatus(200);
        $response->assertSee($profile->name);
    }

    public function test_continue_game_sets_session_and_redirects()
    {
        $this->seed(ProfileSeeder::class);
        $profile = Profile::first();

        $response = $this->post('continue-game/' . $profile->id);
        $response->assertRedirect('/dashboard');
        $this->assertEquals($profile->id, session('profile-id'));
    }

    public function test_delete_profile_deletes_and_redirects()
    {
        $this->seed(ProfileSeeder::class);
        $profile = Profile::first();

        $response = $this->delete('/delete-profile/' . $profile->id);
        $response->assertRedirect('/list-profile');
        $this->assertDatabaseMissing('profiles', ['id' => $profile->id]);
    }
}
