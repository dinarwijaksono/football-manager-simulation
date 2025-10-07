<?php

namespace App\Livewire\Component;

use App\Livewire\Setting\DivisionTemplateList;
use App\Models\DivisionTemplate;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ButtonGenerateDatabase extends Component
{
    public function doGenerate()
    {
        try {
            DB::beginTransaction();

            DB::table('division_templates')->delete();

            // create division
            DivisionTemplate::insert([
                [
                    'country' => 'indonesia',
                    'name' => 'Indonesia Super',
                    'level' => 1,
                    'number_of_club' => 10
                ],
                [
                    'country' => 'indonesia',
                    'name' => 'Indonesia Liga 2',
                    'level' => 2,
                    'number_of_club' => 16
                ],
                [
                    'country' => 'jepang',
                    'name' => 'Jepang 1',
                    'level' => 1,
                    'number_of_club' => 10
                ],
                [
                    'country' => 'jepang',
                    'name' => 'Jepang 2',
                    'level' => 2,
                    'number_of_club' => 16
                ]
            ]);

            $this->dispatch('generate-success');
            $this->dispatch('refresh')->to(DivisionTemplateList::class);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            $this->dispatch('generate-failed');
        }
    }

    public function render()
    {
        return view('livewire.component.button-generate-database');
    }
}
