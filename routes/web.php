<?php
use App\Http\Controllers\Admin\CategoryPackageController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UserVoucherController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Frontend\DepositUserController;
use App\Http\Controllers\Frontend\UserProfileController;
use App\Http\Controllers\Frontend\ValidasiVoucherController;
use App\Http\Controllers\GoogleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});


Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');

Route::middleware(['auth', 'auth.session'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

});

Route::middleware(['auth'])->prefix('dashboard')->name('dashboard.')->group(function () {

    Route::controller(ValidasiVoucherController::class)->group(function () {
        Route::get('/vouchers/history', 'index')->name('voucher.history');
        Route::get('/vouchers/validate', 'showForm')->name('validasi.voucher.form');
        Route::post('/vouchers', 'validasiVoucher')->name('validasi.voucher.submit');

    });

    Route::controller(DepositUserController::class)->group(function () {
        Route::get('/deposit', 'create')->name('deposit.create');
        Route::post('/deposit', 'store')->name('deposit.store');
    });

    Route::controller(UserProfileController::class)->group(function () {
        Route::get('/profile', 'index')->name('user_profiles.index');           // Show profile
        Route::get('/profile/create', 'create')->name('user_profiles.create');   // Form create
        Route::post('/profile', 'store')->name('user_profiles.store');           // Store new profile
        Route::get('/profile/edit', 'edit')->name('user_profiles.edit');         // Form edit
        Route::put('/profile', 'update')->name('user_profiles.update');          // Update profile
        Route::delete('/profile', 'destroy')->name('user_profiles.destroy');     // Delete profile
    });
});


Route::middleware(['auth', 'auth.session'])->prefix('admin')->name('admin.')->group(function () {

    Route::controller(RoleController::class)->group(function () {
        Route::get('/roles', 'index')->name('roles.index');
        Route::get('/roles/create', 'create')->name('roles.create');
        Route::post('/roles', 'store')->name('roles.store');
        Route::get('/roles/{id}/edit', 'edit')->name('roles.edit'); // Rute untuk halaman edit
        Route::put('/roles/{id}', 'update')->name('roles.update'); // Rute untuk update data
        Route::delete('/roles/{id}', 'destroy')->name('roles.destroy');
    });

    Route::controller(UserController::class)->group(function () {
        Route::get('/users', 'index')->name('users.index');
        Route::get('/users/create', 'create')->name('users.create');
        Route::post('/users', 'store')->name('users.store');
        Route::get('/users/{id}/edit', 'edit')->name('users.edit'); // Rute untuk halaman edit
        Route::put('/users/{id}', 'update')->name('users.update'); // Rute untuk update data
        Route::delete('/users/{id}', 'destroy')->name('users.destroy');
    });

    Route::controller(CategoryPackageController::class)->group(function () {
        Route::get('/categorypackage', 'index')->name('categorypackage.index');
        Route::get('/categorypackage/create', 'create')->name('categorypackage.create');
        Route::post('/categorypackage', 'store')->name('categorypackage.store');
        Route::get('/categorypackage/{id}/edit', 'edit')->name('categorypackage.edit'); // Rute untuk halaman edit
        Route::put('/categorypackage/{id}', 'update')->name('categorypackage.update'); // Rute untuk update data
        Route::delete('/categorypackage/{id}', 'destroy')->name('categorypackage.destroy');
    });

    Route::controller(PackageController::class)->group(function () {
        Route::get('/package', 'index')->name('package.index');
        Route::get('/package/create', 'create')->name('package.create');
        Route::post('/package', 'store')->name('package.store');
        Route::get('/package/{id}/edit', 'edit')->name('package.edit'); // Rute untuk halaman edit
        Route::put('/package/{id}', 'update')->name('package.update'); // Rute untuk update data
        Route::delete('/package/{id}', 'destroy')->name('package.destroy');
    });

    Route::controller(UserVoucherController::class)->group(function () {
        Route::get('/user_voucher', 'index')->name('user_voucher.index');
        Route::get('/user_voucher/create', 'create')->name('user_voucher.create');
        Route::post('/user_voucher', 'store')->name('user_voucher.store');
        Route::get('/user_voucher/{id}/edit', 'edit')->name('user_voucher.edit'); // Rute untuk halaman edit
        Route::put('/user_voucher/{id}', 'update')->name('user_voucher.update'); // Rute untuk update data
        Route::delete('/user_voucher/{id}', 'destroy')->name('user_voucher.destroy');
    });

});

require __DIR__ . '/auth.php';
