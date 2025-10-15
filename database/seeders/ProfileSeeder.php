<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profile::create([
            'club_job_id' => NULL,
            'name' => 'test',
            'birt_date' => Carbon::create(1998, 11, 10),
            'current_date' => mktime(0, 0, 0, 1, 1, 2000),
        ]);
    }
}
