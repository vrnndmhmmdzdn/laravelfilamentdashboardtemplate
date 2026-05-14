<?php

use Illuminate\Support\Facades\Route;
use Modules\Invitation\Http\Controllers\InvitationController;

Route::get('/invitation/{slug}/{recipientSlug?}', [InvitationController::class, 'show'])->name('invitation.show');
Route::post('/invitation/{slug}/rsvp', [InvitationController::class, 'rsvp'])->name('invitation.rsvp');
