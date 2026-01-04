<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Settings\GeminiKeyWizardController;
use App\Http\Controllers\Settings\GeminiKeyWizardPublicController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/settings/gemini', [GeminiKeyWizardPublicController::class, 'show'])
    ->name('settings.gemini.show');

Route::post('/settings/gemini', [GeminiKeyWizardPublicController::class, 'store'])
    ->name('settings.gemini.store');

Route::delete('/settings/gemini', [GeminiKeyWizardPublicController::class, 'destroy'])
    ->name('settings.gemini.destroy');

Route::post('/settings/gemini/test', [GeminiKeyWizardPublicController::class, 'test'])
    ->name('settings.gemini.test');
