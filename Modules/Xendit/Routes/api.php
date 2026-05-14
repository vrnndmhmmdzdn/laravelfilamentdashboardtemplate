<?php

use Illuminate\Support\Facades\Route;
use Modules\Xendit\Http\Controllers\XenditController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your module.
|
*/

Route::prefix('xendit')->name('xendit.')->group(function () {
    Route::post('/callback', [XenditController::class, 'callback'])->name('callback');
});
