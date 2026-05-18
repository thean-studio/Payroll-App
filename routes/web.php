<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\AuthController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
// We name this 'login' so the Auth middleware knows where to send guests
Route::get('/', function () { 
    return view('auth.login'); 
})->name('login');

Route::post('/login', [AuthController::class, 'actionLogin'])->name('ActionLogin');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Authenticated Routes (Protected by Auth Middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Shared: Both Admin and User can access their profile
    Route::get('/profile', function () { 
        return view('admin.profile'); 
    })->name('profile');

    /*
    |--- Admin Only Routes ---
    */
    Route::middleware(['can:admin-only'])->group(function () {
        // In routes/web.php
        Route::get('/admin', function () { 
            if(Auth::user()->role !== 'admin') return redirect('/user');
            return view('admin.index'); 
        })->middleware('auth');
        Route::get('/positions', function () { return view('admin.position'); })->name('admin.positions');
        Route::get('/employees', function () { return view('admin.employee'); })->name('admin.employees');
        Route::get('/users', function () { return view('admin.users'); })->name('admin.users');
        Route::get('/payrolls', function () { return view('admin.payroll'); })->name('admin.payrolls');
        Route::get('/attendances', function () { return view('admin.attendances'); })->name('admin.attendances');
    });

    /*
    |--- User/Employee Only Routes ---
    */
    Route::get('/user', function () {
        return view('users.attendance'); 
    })->middleware('auth');

});