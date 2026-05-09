<?php

use Illuminate\Foundation\Application;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    
    // Ticket management routes [cite: 14]
    Route::resource('tickets', TicketController::class)->only(['index', 'store', 'show']);
    
    // Admin ta pamanak ticket status update kala haka [cite: 16, 35]
    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])
        ->name('tickets.update-status');

    // Replies danna (Threaded discussion) [cite: 18, 36]
    Route::post('/tickets/{ticket}/comments', [CommentController::class, 'store'])
        ->name('comments.store');
});


Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});
