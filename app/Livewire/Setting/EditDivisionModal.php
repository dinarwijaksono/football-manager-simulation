<?php

namespace App\Livewire\Setting;

use App\Models\ClubTemplate;
use App\Models\DivisionTemplate;
use App\Services\GenerateDatabaseService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditDivisionModal extends Component
{
    protected $generateDatabaseService;

    public $isHidden = true;
    public $id;

    public $name;
    public $numberOfClub;

    public function boot()
    {
        $this->generateDatabaseService = app()->make(GenerateDatabaseService::class);
    }

    public function getListeners()
    {
        return [
            'set-hidden' => 'setHidden',
            'set-seen' => 'setSeen'
        ];
    }

    public function getRules()
    {
        return [
            'name' => 'required',
            'numberOfClub' => 'required|numeric|min:4|max:30'
        ];
    }

    public function save()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            DivisionTemplate::where('id', $this->id)
                ->update([
                    'name' => $this->name,
                    'number_of_club' => $this->numberOfClub
                ]);

            ClubTemplate::where('division_template_id', $this->id)->delete();
            $this->generateDatabaseService->generateClub($this->id);

            $this->dispatch('update-success');
            $this->dispatch('refresh')->to(ClubTemplateList::class);

            $this->reset(['id', 'name', 'numberOfClub']);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
    }

    public function setHidden()
    {
        $this->isHidden = true;
    }

    public function setSeen($id)
    {
        $this->isHidden = false;

        $division = DivisionTemplate::find($id);

        if (!$division) {
            $this->dispatch('division-not-found');
            $this->setHidden();
            return;
        }

        $this->id = $id;
        $this->name = $division->name;
        $this->numberOfClub = $division->number_of_club;
    }

    public function render()
    {
        return view('livewire.setting.edit-division-modal');
    }
}
