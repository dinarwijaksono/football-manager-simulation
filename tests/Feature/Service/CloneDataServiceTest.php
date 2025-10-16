<?php

namespace Tests\Feature\Service;

use App\Models\Division;
use App\Models\DivisionTemplate;
use App\Services\CloneDataService;
use Database\Seeders\DivisionTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CloneDataServiceTest extends TestCase
{
    public function test_clone_division_copies_data_from_template()
    {
        // Arrange: buat data template
        $this->seed(DivisionTemplateSeeder::class);

        $profileId = 123;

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
}
