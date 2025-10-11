<?php

namespace App\Livewire\Setting;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ClubTemplateList extends Component
{
    public $listClub;

    public function boot()
    {
        $this->listClub = DB::table('club_templates')
            ->join('division_templates', 'division_templates.id', '=', 'club_templates.division_template_id')
            ->select('club_templates.*', 'division_templates.name as division_name')
            ->get()
            ->groupBy('division_name')
            ->toArray();
    }

    public function getListeners()
    {
        return [
            'refresh' => 'boot'
        ];
    }

    public function render()
    {
        return view('livewire.setting.club-template-list');
    }
}
