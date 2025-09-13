<?php
use Illuminate\Support\Facades\Route;

// Stub login and register routes for development
Route::get('login', function() {
    return 'Login page placeholder';
})->name('login');

Route::get('register', function() {
    return 'Register page placeholder';
})->name('register');
