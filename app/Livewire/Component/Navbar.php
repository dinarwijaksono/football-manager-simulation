<?php

namespace App\Livewire\Component;

use App\Models\Club;
use App\Models\Profile;
use App\Services\NextDayService;
use Livewire\Component;

class Navbar extends Component
{
    public $profile;
    public $currentDate;
    public $club;

    public function boot()
    {
        $this->profile = Profile::where('id', session()->get('profile-id'))->first();

        $this->currentDate = date('j F', $this->profile->current_date);

        if (!is_null($this->profile->club_job_id)) {
            $this->club = Club::where('id', $this->profile->club_job_id)->first();
        }
    }

    public function getListeners()
    {
        return [
            'refresh' => 'boot'
        ];
    }

    public function nextDay()
    {
        $service = new NextDayService($this->profile->id);
        $service->nextDay($this->profile->id);

        $this->dispatch('refresh')->self();
    }

    public function render()
    {
        return view('livewire.component.navbar');
    }
}
