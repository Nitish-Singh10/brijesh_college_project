<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// auth check route
Route::get('/auth', function () {
    if (auth()->check()) {
        // User is logged in
        $user = auth()->user(); // get logged-in user details
        return response()->json([
            'status' => true,
            'message' => 'User is authenticated',
            'data' => $user
        ]);
    } else {
        // User is not logged in
        return response()->json([
            'status' => false,
            'message' => 'No user is logged in'
        ]);
    }
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::post('/signup', [UserController::class, 'signup']);
Route::post('/login', [UserController::class, 'login']);
Route::get('/logout', [UserController::class, 'logout']);
Route::get('/createresume', [DashboardController::class, 'resume']);
Route::post('/submitresume', [DashboardController::class, 'submitresume']);
Route::get('/print/{id}', [DashboardController::class, 'print'])->name('resume.print');