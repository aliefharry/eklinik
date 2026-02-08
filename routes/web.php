<?php

use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;

Route::redirect('/', '/login');

Route::get('/index', function () {
    return view('index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// user
Route::get('/user/list', [UserController::class, 'index'])->name('user.index');
Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
Route::get('/users/datatable', [UserController::class, 'datatable'])->name('users.datatable');
Route::get('/users/detail/{id}', [UserController::class, 'detail'])->name('users.detail');

// roles
Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
Route::patch('/roles/{role}/toggle', [RoleController::class, 'toggle'])->name('roles.toggle');
// end roles

// doctor
Route::get('/doctors/list', [DoctorController::class, 'index'])->name('doctors.index');
Route::get('/doctors/register', [DoctorController::class, 'add'])->name('doctors.register');
Route::get('/doctors/edit', [DoctorController::class, 'edit'])->name('doctors.edit');
Route::post('/doctors/store', [DoctorController::class, 'store'])->name('doctors.store');
Route::put('/doctors/{doctor}', [DoctorController::class, 'update'])->name('doctors.update');
Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
Route::get('/doctors/datatable', [DoctorController::class, 'datatable'])->name('doctors.datatable');
Route::get('/doctors/show/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');

Route::middleware(['auth', 'role:admin'])->group(function () {
    
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user', function () {
        return view('user.dashboard');
    });
});

require __DIR__.'/auth.php';
