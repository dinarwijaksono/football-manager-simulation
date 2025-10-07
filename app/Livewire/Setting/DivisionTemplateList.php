<?php

namespace App\Livewire\Setting;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class DivisionTemplateList extends Component
{
    public $listDivision;

    public function boot()
    {
        $this->listDivision = DB::table('division_templates')
            ->select('*')
            ->get()
            ->groupBy('country')
            ->toArray();
    }

    public function getListeners()
    {
        return [
            'refresh' => 'boot'
        ];
    }

    public function seenEditDivisionModal($id)
    {
        $this->dispatch('set-seen', id: $id)->to(EditDivisionModal::class);
    }

    public function render()
    {
        return view('livewire.setting.division-template-list');
    }
}
