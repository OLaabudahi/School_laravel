<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\StudentClassController;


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

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.index');
    })->name('dashboard');
});
Route::get('admin/logout', [AdminController::class,'logout'])->name('admin.logout');

// User Mangment Routes
Route::group([
    'prefix' => 'dashboard/users',
    'as' => 'dashboard.users.',
], function () {

    Route::get('/index', [UserController::class, 'index'])->name('index');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('/store', [UserController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
    Route::get('/delete/{id}', [UserController::class, 'destroy'])->name('delete');

});

// Profile Mangment Routes
Route::group([
    'prefix' => 'dashboard/profile',
    'as' => 'dashboard.profile.',
], function () {

    Route::get('/index', [ProfileController::class, 'index'])->name('index');
    Route::get('/create', [ProfileController::class, 'create'])->name('create');
    Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
    Route::post('/store', [ProfileController::class, 'store'])->name('store');
    Route::get('/password', [ProfileController::class, 'password'])->name('password');
    Route::put('/changePassword', [ProfileController::class, 'changePassword'])->name('changePassword');

});
// setups Mangment Routes
Route::group([
    'prefix' => 'dashboard/setups/classes',
    'as' => 'dashboard.setups.classes.',
], function () {



});

