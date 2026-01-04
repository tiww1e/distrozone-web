<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - DistroZone
|--------------------------------------------------------------------------
*/

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication Routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Kasir Routes
Route::prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/dashboard', function () {
        return view('kasir.dashboard');
    })->name('dashboard');
    
    Route::get('/laporan', function () {
        return view('kasir.laporan');
    })->name('laporan');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    Route::get('/karyawan', function () {
        return view('admin.karyawan');
    })->name('karyawan');
    
    Route::get('/products', function () {
        return view('admin.products');
    })->name('products');
    
    Route::get('/laporan', function () {
        return view('admin.laporan');
    })->name('laporan');
    
    Route::get('/settings', function () {
        return view('admin.settings');
    })->name('settings');
});

// Customer Routes
Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', function () {
        return view('customer.index');
    })->name('dashboard');
    
    Route::get('/products', function () {
        return view('customer.products');
    })->name('products');
    
    Route::get('/cart', function () {
        return view('customer.cart');
    })->name('cart');
    
    Route::get('/checkout', function () {
        return view('customer.checkout');
    })->name('checkout');
    
    Route::get('/orders', function () {
        return view('customer.orders');
    })->name('orders');
    
    Route::get('/profile', function () {
        return view('customer.profile');
    })->name('profile');
});

// Customer Service Routes
Route::prefix('cs')->name('cs.')->group(function () {
    Route::get('/dashboard', function () {
        return view('cs.dashboard');
    })->name('dashboard');
    
    Route::get('/chat', function () {
        return view('cs.chat');
    })->name('chat');
});

// Logout Route
Route::post('/logout', function () {
    session()->flush();
    return redirect()->route('login');
})->name('logout');