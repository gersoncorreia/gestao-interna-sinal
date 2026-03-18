<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\ServiceOrders\Index as ServiceOrdersIndex;
use App\Livewire\ServiceOrders\Create as ServiceOrdersCreate;
use App\Livewire\ServiceOrders\Show;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/login', Login::class)->name('login');

Route::middleware('auth')->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');
    Route::get('/profile', \App\Livewire\Users\Profile::class)->name('profile');

    Route::prefix('service-orders')->name('service-orders.')->group(function () {
        Route::get('/', ServiceOrdersIndex::class)->name('index');
        Route::get('/{id}', Show::class)->name('show');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', \App\Livewire\Admin\Users\Index::class)->name('users.index');
        Route::get('/departments', \App\Livewire\Admin\Departments\Index::class)->name('departments.index');
        Route::get('/service-types', \App\Livewire\Admin\ServiceTypes\Index::class)->name('service-types.index');
        Route::get('/profiles', \App\Livewire\Admin\Profiles\Index::class)->name('profiles.index');
    });

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});
