<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppUserController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\RentalRequestController; 
Route::get('/', function () {
    return view('home');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function () {
    
    Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
    
 
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('users', AppUserController::class);
    Route::resource('properties', PropertyController::class);
    Route::resource('contracts', ContractController::class);
    Route::resource('maintenance', MaintenanceController::class)->parameters([
        'maintenance' => 'maintenanceRequest'
    ]);
    Route::resource('invoices', InvoiceController::class);
    Route::resource('payments', PaymentController::class);
    Route::resource('profiles', ProfileController::class);

    Route::get('/profile', [AppUserController::class, 'profile'])->name('profile');
    Route::post('/profile', [AppUserController::class, 'updateProfile'])->name('profile.update');
    
    Route::get('/my-profile', [ProfileController::class, 'myProfile'])->name('profiles.my-profile');
    Route::post('/my-profile', [ProfileController::class, 'updateMyProfile'])->name('profiles.update-my-profile');

    Route::get('/rental-requests/{property}/create', [RentalRequestController::class, 'create'])
        ->name('rental-requests.create');
    
    Route::post('/rental-requests/{property}', [RentalRequestController::class, 'store'])
        ->name('rental-requests.store');
    
    Route::get('/rental-requests', [RentalRequestController::class, 'index'])
        ->name('rental-requests.index');
    
    Route::post('/rental-requests/{rentalRequest}/approve', [RentalRequestController::class, 'approve'])
        ->name('rental-requests.approve');
    
    Route::post('/rental-requests/{rentalRequest}/reject', [RentalRequestController::class, 'reject'])
        ->name('rental-requests.reject');

});