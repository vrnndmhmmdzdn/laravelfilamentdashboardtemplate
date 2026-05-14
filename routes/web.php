<?php

use App\Services\ChangeLogService;
use Illuminate\Support\Facades\Route;
use App\Services\ModuleService;

Route::get('/', function () {
    return view('welcome', [
        'modules' => ModuleService::getModules()
    ]);
});

Route::get('/changelog', function () {
    $changeLog = ChangeLogService::getData();
    $releases = collect($changeLog['releases'] ?? [])->reverse()->values()->all();

    return view('changelog.index', [
        'title' => $changeLog['title'] ?? 'Rilis Source Code',
        'releases' => $releases,
    ]);
})->name('changelog.public');
