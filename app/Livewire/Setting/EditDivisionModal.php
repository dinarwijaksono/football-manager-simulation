<?php

namespace App\Livewire\Setting;

use App\Models\DivisionTemplate;
use Livewire\Component;

class EditDivisionModal extends Component
{
    public $isHidden = true;
    public $id;

    public $name;
    public $numberOfClub;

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

        DivisionTemplate::where('id', $this->id)
            ->update([
                'name' => $this->name,
                'number_of_club' => $this->numberOfClub
            ]);

        $this->dispatch('update-success');
        $this->reset(['id', 'name', 'numberOfClub']);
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
