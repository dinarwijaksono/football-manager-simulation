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
            ->select(
                'club_templates.*',
                'club_templates.name as club_name',
                'division_templates.id as division_id',
                'division_templates.name as division_name'
            )
            ->get()
            ->sortBy('club_name')
            ->sortBy('division_id')
            ->groupBy('division_name')
            ->toArray();
    }

    public function getListeners()
    {
        return [
            'refresh' => 'boot'
        ];
    }

    public function openModalEditClub(int $id)
    {
        $this->dispatch('set-seen', id: $id)->to(EditClubModal::class);
    }

    public function render()
    {
        return view('livewire.setting.club-template-list');
    }
}
