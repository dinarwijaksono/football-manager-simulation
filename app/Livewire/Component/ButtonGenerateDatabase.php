<?php

namespace App\Livewire\Component;

use App\Livewire\Setting\ClubTemplateList;
use App\Livewire\Setting\DivisionTemplateList;
use App\Models\DivisionTemplate;
use App\Services\GenerateDatabaseService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class ButtonGenerateDatabase extends Component
{
    protected $generateDatabaseService;

    public function boot()
    {
        $this->generateDatabaseService = app()->make(GenerateDatabaseService::class);
    }

    public function doGenerate()
    {
        try {
            DB::beginTransaction();

            DB::table('division_templates')->delete();

            // create division
            $division = $this->generateDatabaseService->createDivisions();

            // generate club
            foreach ($division as $key) {
                $this->generateDatabaseService->generateClub($key->id);
            }

            $this->dispatch('generate-success');
            $this->dispatch('refresh')->to(ClubTemplateList::class);
            $this->dispatch('refresh')->to(DivisionTemplateList::class);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            Log::error("Generate division error", [
                'message' => $th->getMessage()
            ]);

            $this->dispatch('generate-failed');
        }
    }

    public function render()
    {
        return view('livewire.component.button-generate-database');
    }
}
