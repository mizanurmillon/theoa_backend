<?php

use App\Http\Controllers\Web\Backend\CelebrityVoiceController;
use App\Http\Controllers\Web\Backend\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');


//celebrity_voice routes
Route::controller(CelebrityVoiceController::class)->group(function () {
    Route::get('/celebrity-voice', 'index')->name('admin.celebrity_voice.index');
    Route::get('/celebrity-voice/create', 'create')->name('admin.celebrity_voice.create');
    Route::post('/celebrity-voice/store', 'store')->name('admin.celebrity_voice.store');
    Route::get('/celebrity-voice/edit/{id}', 'edit')->name('admin.celebrity_voice.edit');
    Route::post('/celebrity-voice/update/{id}', 'update')->name('admin.celebrity_voice.update');
    Route::get('/celebrity-voice/status/{id}', 'status')->name('admin.celebrity_voice.status');
    Route::delete('/celebrity-voice/destroy/{id}', 'destroy')->name('admin.celebrity_voice.destroy');
});