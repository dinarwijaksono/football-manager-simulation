<?php

namespace App\Livewire\Setting;

use App\Models\ClubTemplate;
use App\Models\DivisionTemplate;
use App\Services\GenerateDatabaseService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class EditClubModal extends Component
{
    public $isHidden = true;
    public $id;

    public $name;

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
            'name' => 'required'
        ];
    }

    public function save()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            ClubTemplate::where('id', $this->id)
                ->update([
                    'name' => $this->name,
                ]);

            $this->dispatch('update-success');
            $this->dispatch('refresh')->to(ClubTemplateList::class);

            $this->reset(['id', 'name', 'numberOfPlayer']);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            Log::error('update club error', [
                'message' => $th->getMessage()
            ]);
        }
    }

    public function setHidden()
    {
        $this->isHidden = true;
    }

    public function setSeen($id)
    {
        $this->isHidden = false;

        $club = ClubTemplate::find($id);

        if (!$club) {
            $this->dispatch('division-not-found');
            $this->setHidden();
            return;
        }

        $this->id = $id;
        $this->name = $club->name;
    }

    public function render()
    {
        return view('livewire.setting.edit-club-modal');
    }
}
