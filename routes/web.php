<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/profile', App\Livewire\Users\Profile::class)->name('profile');
