<?php

namespace App\Livewire\Competition;

use App\Models\Division;
use Livewire\Component;

class SubNavbar extends Component
{
    public $competitionId;
    public $division;
    public $currentPath;

    public function boot()
    {
        $path = $_SERVER['REQUEST_URI'];
        $this->currentPath = explode('/', $path)[2];

        $this->division = Division::find($this->competitionId);
    }

    public function render()
    {
        return view('livewire.competition.sub-navbar');
    }
}
