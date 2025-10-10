<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('migrate:fresh-test', function () {

    if (env("DB_CONNECTION") == 'mysql') {
        config(['database.default' => 'mysql-test']);
    }

    if (env("DB_CONNECTION") == 'sqlite') {
        config(['database.default' => 'sqlite-test']);
    }

    Artisan::call('migrate:fresh');

    $this->comment("Success....");
})->purpose('Migrate database test');
