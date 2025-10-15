<?php

namespace App\Livewire\Component;

use App\Models\Profile;
use Livewire\Component;

class Navbar extends Component
{
    public $profileName;
    public $currentDate;

    public function boot()
    {
        $profile = Profile::where('id', session()->get('profile-id'))->first();

        $this->profileName = $profile->name;
        $this->currentDate = date('j F', $profile->current_date);
    }

    public function render()
    {
        return view('livewire.component.navbar');
    }
}
