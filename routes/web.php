<?php

use App\Livewire\Todo\TodoApp;
use App\Livewire\User\CreateUser;
use App\Livewire\User\IndexUser;
use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome');
Route::get('/user',IndexUser::class)->name('users.index');
Route::get('/user/create',CreateUser::class)->name('users.create');
Route::get('/user/{user}/edit',CreateUser::class)->name('users.edit');

Route::get('/todo',TodoApp::class)->name('todo.index');


Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');


require __DIR__.'/auth.php';
