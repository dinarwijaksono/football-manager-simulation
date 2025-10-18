<?php

namespace App\Livewire\Club;

use App\Models\Club;
use Livewire\Component;

class SubNavbar extends Component
{
    public $currentPath;

    public $clubId;
    public $club;

    public function boot()
    {
        $this->currentPath = explode('/', $_SERVER['REQUEST_URI'])[2];

        $this->club = Club::find($this->clubId);
    }

    public function render()
    {
        return view('livewire.club.sub-navbar');
    }
}
