<?php

namespace Tests\Feature\Services;

use App\Services\MatchSimulatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MatchSimulatorServiceTest extends TestCase
{
    private $matchSimulatorService;

    public function setUp(): void
    {
        parent::setUp();

        $this->matchSimulatorService = app()->make(MatchSimulatorService::class);
    }

    public function test_simulate(): void
    {
        $home = [
            'name' => 'Garuda FC',
            'attack' => 100,
            'midfield' => 20,
            'defense' => 100
        ];

        $away = [
            'name' => 'Elang FC',
            'attack' => 5,
            'midfield' => 80,
            'defense' => 80
        ];

        $response = $this->matchSimulatorService->simulate($home, $away);

        $this->assertIsArray($response);

        dd($response);
    }
}
