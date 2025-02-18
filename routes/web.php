<?php

use Illuminate\Support\Facades\Route;



use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParticipantsController;
use App\Http\Controllers\DonationsController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\GoalsController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Auth::routes();

// Routes Protected by Authentication
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/participants', [ParticipantsController::class, 'index'])->name('participants');

    Route::get('/donations', [DonationsController::class, 'index'])->name('donations');
    Route::get('/donations/view/{id}', [DonationsController::class, 'viewLead'])->name('donations.view');
    Route::post('/donations/update/{id}', [DonationsController::class, 'updateLead'])->name('donations.update');
    
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/goals', [GoalsController::class, 'index'])->name('goals');
    
});
