<?php

use App\Http\Controllers\ColocationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HouseholdController;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::post('/demo', function () {
    abort_unless(config('easy.demo'), 404);
    auth()->login(User::where('email', 'room0@example.invalid')->firstOrFail());
    request()->session()->regenerate();

    return redirect()->route('dashboard');
})->middleware('throttle:15,1')->name('demo');
Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::post('/foyers/{home}/invitations', [HouseholdController::class, 'invite'])->middleware('throttle:10,1')->name('invite');
    Route::match(['get', 'post'], '/invitation/{token}', [HouseholdController::class, 'join'])->name('join.show');
    Route::post('/foyers/{home}/remboursements', [HouseholdController::class, 'received'])->name('received');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/colocations/create', [ColocationController::class, 'create'])
        ->middleware('auth')
        ->name('colocations.create');

    Route::post('/colocations', [ColocationController::class, 'store'])
        ->middleware('auth')
        ->name('colocations.store');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('verified')
        ->name('dashboard');
});

require __DIR__.'/auth.php';
