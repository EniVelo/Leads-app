<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadActivityController;
use App\Http\Controllers\LeadAttachmentController;
use App\Http\Controllers\LeadTaskController;
use App\Http\Controllers\CustomerActivityController;
use App\Http\Controllers\CustomerAttachmentController;
use App\Http\Controllers\CustomerTaskController;


Route::get('/', fn() => redirect('/register'));

// -------------------- Guest Routes --------------------
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/forgot-password', [PasswordController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'email'])->name('password.email');

    Route::get('/reset-password/{token}', [PasswordController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'update'])->name('password.update');
});

// -------------------- Auth Routes --------------------
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // -------------------- Leads Routes (All authenticated users) --------------------
    Route::prefix('leads')->name('leads.')->group(function () {
        Route::get('/', [LeadController::class, 'index'])->name('index');
        Route::get('/create', [LeadController::class, 'create'])->name('create');
        Route::post('/', [LeadController::class, 'store'])->name('store');

        // BULK DELETE
        Route::delete('/bulk-delete', [LeadController::class, 'bulkDelete'])->name('bulk-delete');

        Route::get('/{lead}', [LeadController::class, 'show'])->name('show');
        Route::get('/{lead}/edit', [LeadController::class, 'edit'])->name('edit');
        Route::put('/{lead}', [LeadController::class, 'update'])->name('update');
        Route::delete('/{lead}', [LeadController::class, 'destroy'])->name('destroy');
        Route::post('/{lead}/convert', [LeadController::class, 'convert'])->name('convert');
    });

    // -------------------- Customers Routes (All authenticated users) --------------------
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::get('/create', [CustomerController::class, 'create'])->name('create');
        Route::post('/', [CustomerController::class, 'store'])->name('store');

        // BULK DELETE
        Route::delete('/bulk-delete', [CustomerController::class, 'bulkDelete'])->name('bulk-delete');

        Route::get('/{customer}', [CustomerController::class, 'show'])->name('show');
        Route::get('/{customer}/edit', [CustomerController::class, 'edit'])->name('edit');
        Route::put('/{customer}', [CustomerController::class, 'update'])->name('update');
        Route::delete('/{customer}', [CustomerController::class, 'destroy'])->name('destroy');
    });

    // -------------------- Users Routes (Admin ONLY) --------------------
    Route::middleware('role:admin')->prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');

        // BULK DELETE
        Route::delete('/bulk-delete', [UserController::class, 'bulkDelete'])->name('bulk-delete');

        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });
});
Route::middleware('auth')->group(function () {
    Route::resource('users', UserController::class);
    Route::delete('/users/bulk-delete', [UserController::class, 'bulkDelete'])->name('users.bulk-delete');
});



Route::get('/users', [UserController::class, 'index'])->name('users.index');


// Lead Activities
Route::post('leads/{lead}/activities', [LeadActivityController::class, 'store'])
    ->name('leads.activities.store');
Route::delete('leads/activities/{activity}', [LeadActivityController::class, 'destroy'])
    ->name('leads.activities.destroy');

// Lead Attachments
Route::post('leads/{lead}/attachments', [LeadAttachmentController::class, 'store'])
    ->name('leads.attachments.store');
Route::get('leads/attachments/{attachment}/download', [LeadAttachmentController::class, 'download'])
    ->name('leads.attachments.download');
Route::delete('leads/attachments/{attachment}', [LeadAttachmentController::class, 'destroy'])
    ->name('leads.attachments.destroy');


// Lead Tasks
Route::post('leads/{lead}/tasks', [LeadTaskController::class, 'store'])
    ->name('leads.tasks.store');
Route::patch('leads/tasks/{task}/complete', [LeadTaskController::class, 'complete'])
    ->name('leads.tasks.complete');
Route::delete('leads/tasks/{task}', [LeadTaskController::class, 'destroy'])
    ->name('leads.tasks.destroy');


// Customer Activities
Route::post('customers/{customer}/activities', [CustomerActivityController::class, 'store'])->name('customers.activities.store');
Route::delete('customers/activities/{activity}', [CustomerActivityController::class, 'destroy'])->name('customers.activities.destroy');

// Customer Attachments
Route::post('customers/{customer}/attachments', [CustomerAttachmentController::class, 'store'])->name('customers.attachments.store');
Route::get('customers/attachments/{id}/download', [CustomerAttachmentController::class, 'download'])->name('customers.attachments.download');
Route::delete('customers/attachments/{id}', [CustomerAttachmentController::class, 'destroy'])->name('customers.attachments.destroy');

// Customer Tasks
Route::post('customers/{customer}/tasks', [CustomerTaskController::class, 'store'])->name('customers.tasks.store');
Route::patch('customers/tasks/{task}/complete', [CustomerTaskController::class, 'complete'])->name('customers.tasks.complete');
Route::delete('customers/tasks/{task}', [CustomerTaskController::class, 'destroy'])->name('customers.tasks.destroy');
