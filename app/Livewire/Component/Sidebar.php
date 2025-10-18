<?php

namespace App\Livewire\Component;

use App\Models\Profile;
use Livewire\Component;

class Sidebar extends Component
{
    public $profile;

    public function boot()
    {
        $this->profile = Profile::find(session('profile-id'));
    }

    public function render()
    {
        return view('livewire.component.sidebar');
    }
}
