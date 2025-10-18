<?php

namespace Tests\Feature\Service;

use App\Models\ClubTemplate;
use App\Models\Division;
use App\Models\DivisionTemplate;
use App\Models\Profile;
use App\Services\CloneDataService;
use Database\Seeders\ClubTemplateSeeder;
use Database\Seeders\DivisionTemplateSeeder;
use Database\Seeders\ProfileSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CloneDataServiceTest extends TestCase
{
    public function test_clone_data_clones_division_and_club_and_commits_transaction()
    {
        // Arrange: seed division and club templates
        $this->seed(DivisionTemplateSeeder::class);
        $this->seed(ClubTemplateSeeder::class);
        $this->seed(ProfileSeeder::class);

        $profileId = Profile::first()->id;
        $service = new CloneDataService();

        // Act: call cloneData
        $service->cloneData($profileId);

        // Assert: division data exists
        $template = DivisionTemplate::first();
        $this->assertDatabaseHas('divisions', [
            'profile_id' => $profileId,
            'name' => $template->name,
            'country_id' => $template->country_id,
            'country' => $template->country,
            'level' => $template->level,
            'number_of_promotion' => $template->number_of_promotion,
            'number_of_degradation' => $template->number_of_degradation,
        ]);

        // Assert: club data exists
        $clubTemplate = ClubTemplate::first();
        $this->assertDatabaseHas('clubs', [
            'profile_id' => $profileId,
            'name' => $clubTemplate->name
        ]);
    }

    public function test_clone_division_copies_data_from_template()
    {
        // Arrange: buat data template
        $this->seed(DivisionTemplateSeeder::class);
        $this->seed(ProfileSeeder::class);

        $profileId = Profile::first()->id;

        // Act: clone data
        $service = new CloneDataService();
        $service->cloneDivision($profileId);

        $template = DivisionTemplate::first();
        // Assert: data sudah masuk ke tabel Division
        $this->assertDatabaseHas('divisions', [
            'profile_id' => $profileId,
            'name' => $template->name,
            'country_id' => $template->country_id,
            'country' => $template->country,
            'level' => $template->level,
            'number_of_promotion' => $template->number_of_promotion,
            'number_of_degradation' => $template->number_of_degradation,
        ]);
    }

    public function test_clone_club_copies_data_from_template()
    {
        // Arrange: seed division and club templates
        $this->seed(DivisionTemplateSeeder::class);
        $this->seed(ClubTemplateSeeder::class);
        $this->seed(ProfileSeeder::class);

        $profileId = Profile::first()->id;

        $clubTemplate = ClubTemplate::first();

        // Act: clone division
        $service = new CloneDataService();
        $service->cloneDivision($profileId);

        // Act: clone club data
        $service->cloneClub($profileId);

        // Assert: data sudah masuk ke tabel clubs
        $this->assertDatabaseHas('clubs', [
            'profile_id' => $profileId,
            'name' => $clubTemplate->name
        ]);
    }
}
