<?php

use App\Http\Controllers\ThesisPdfController;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');
Route::livewire('browse', 'pages::browse')->name('browse');
Route::livewire('theses/{thesis}', 'pages::theses.show')->name('theses.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::get('theses/{thesis}/pdf', ThesisPdfController::class)->name('theses.pdf');
});

require __DIR__.'/settings.php';
