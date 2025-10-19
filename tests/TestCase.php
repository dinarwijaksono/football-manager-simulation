<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    public function setUp(): void
    {
        parent::setUp();

        if (env("DB_CONNECTION") == 'mysql') {
            config(['database.default' => 'mysql-test']);
        }

        if (env("DB_CONNECTION") == 'sqlite') {
            config(['database.default' => 'sqlite-test']);
        }

        DB::table('users')->delete();
        DB::table('division_templates')->delete();
        DB::table('club_templates')->delete();
        DB::table('profiles')->delete();
        DB::table('divisions')->delete();
        DB::table('clubs')->delete();
        DB::table('standings')->delete();
        DB::table('match_schedules')->delete();
    }
}
