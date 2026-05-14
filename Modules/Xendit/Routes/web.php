<?php

use Illuminate\Support\Facades\Route;
use Modules\Xendit\Http\Controllers\XenditController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your module.
|
*/

Route::prefix('xendit')->name('xendit.')->group(function () {
    Route::get('/success', [XenditController::class, 'success'])->name('success');
    Route::get('/failure', [XenditController::class, 'failure'])->name('failure');
});
