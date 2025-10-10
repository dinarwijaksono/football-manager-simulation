<?php

namespace Tests\Feature\Services;

use App\Models\DivisionTemplate;
use App\Services\GenerateDatabaseService;
use Database\Seeders\DivisionTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class GenerateDatabaseServiceTest extends TestCase
{
    protected $generateDatabaseService;

    public function setUp(): void
    {
        parent::setUp();

        $this->generateDatabaseService = app()->make(GenerateDatabaseService::class);
    }

    public function test_create_division_success()
    {
        $response = $this->generateDatabaseService->createDivisions();

        $this->assertEquals(count($response), DivisionTemplate::count());
    }

    public function test_generate_club_success()
    {
        $this->seed(DivisionTemplateSeeder::class);

        $division = DivisionTemplate::first();

        $response = $this->generateDatabaseService->generateClub($division->id);

        $this->assertDatabaseCount('club_templates', $division->number_of_club);
    }
}
