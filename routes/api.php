<?php

use App\Http\Controllers\SsoProviderController;
use Illuminate\Support\Facades\Route;

Route::post('/sso/validate', [SsoProviderController::class, 'validateToken'])
    ->middleware('throttle:60,1')
    ->name('api.sso.validate');
