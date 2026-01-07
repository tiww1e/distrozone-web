<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CustomerController;
use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\KasirController;

/*
|--------------------------------------------------------------------------
| Web Routes - DistroZone
|--------------------------------------------------------------------------
*/

// Welcome / Landing Page
Route::get('/', function () {
    // If logged in, redirect to appropriate dashboard
    if (session('token')) {
        $role = session('role');
        if ($role === 'customer') {
            return redirect()->route('customer.products');
        } elseif ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('kasir.dashboard');
        }
    }
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.post');
});


Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.check:customer'])->prefix('customer')->name('customer.')->group(function () {
    
    // Dashboard / Home
    Route::get('/', [CustomerController::class, 'index'])->name('index');
    
    // Products
    Route::get('/products', [CustomerController::class, 'products'])->name('products');
    Route::get('/api/products', [CustomerController::class, 'getProducts'])->name('api.products');
    Route::get('/api/products/{id}', [CustomerController::class, 'getProductDetail'])->name('api.product.detail');
    Route::get('/api/search', [CustomerController::class, 'searchProducts'])->name('api.search');
    
    // Cart Management (Session-based)
    Route::get('/cart', [CustomerController::class, 'cart'])->name('cart');
    Route::get('/cart/get', [CustomerController::class, 'getCart'])->name('cart.get');
    Route::post('/cart/add', [CustomerController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update', [CustomerController::class, 'updateCart'])->name('cart.update');
    Route::delete('/cart/remove/{id_kaos}', [CustomerController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/cart/clear', [CustomerController::class, 'clearCart'])->name('cart.clear');
    
    // Checkout & Payment
    Route::get('/checkout', [CustomerController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/process', [CustomerController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/payment/{id}/upload', [CustomerController::class, 'showPaymentUpload'])->name('payment.upload');
    Route::post('/payment/{id}/upload', [CustomerController::class, 'uploadPayment'])->name('payment.submit');
    
    // Orders
    Route::get('/orders', [CustomerController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [CustomerController::class, 'orderDetail'])->name('order.detail');
    Route::post('/orders/{id}/cancel', [CustomerController::class, 'cancelOrder'])->name('order.cancel');
    
    // Profile
    Route::get('/profile', [CustomerController::class, 'profile'])->name('profile');
    Route::put('/profile', [CustomerController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [CustomerController::class, 'changePassword'])->name('profile.password');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.check:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Products Management
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::get('/api/products', [AdminController::class, 'getProducts'])->name('api.products');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{id}', [AdminController::class, 'getProduct'])->name('products.show');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('products.delete');
    Route::post('/products/{id}/upload-foto', [AdminController::class, 'uploadProductPhoto'])->name('products.upload-photo');
    
    // Stock Management
    Route::get('/stock', [AdminController::class, 'stock'])->name('stock');
    Route::post('/stock/{id_kaos}', [AdminController::class, 'updateStock'])->name('stock.update');
    Route::get('/stock/alerts', [AdminController::class, 'stockAlerts'])->name('stock.alerts');
    
    // Karyawan Management
    Route::get('/karyawan', [AdminController::class, 'karyawan'])->name('karyawan');
    Route::get('/api/karyawan', [AdminController::class, 'getKaryawan'])->name('api.karyawan');
    Route::post('/karyawan', [AdminController::class, 'storeKaryawan'])->name('karyawan.store');
    Route::get('/karyawan/{id}', [AdminController::class, 'getKaryawanDetail'])->name('karyawan.show');
    Route::put('/karyawan/{id}', [AdminController::class, 'updateKaryawan'])->name('karyawan.update');
    Route::delete('/karyawan/{id}', [AdminController::class, 'deleteKaryawan'])->name('karyawan.delete');
    Route::post('/karyawan/{id}/reset-password', [AdminController::class, 'resetKaryawanPassword'])->name('karyawan.reset-password');
    Route::post('/karyawan/{id}/toggle-status', [AdminController::class, 'toggleKaryawanStatus'])->name('karyawan.toggle-status');
    
    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/reports/sales', [AdminController::class, 'salesReport'])->name('reports.sales');
    Route::get('/reports/profit', [AdminController::class, 'profitReport'])->name('reports.profit');
    Route::get('/reports/export/pdf', [AdminController::class, 'exportReportPdf'])->name('reports.export.pdf');
    Route::get('/reports/export/excel', [AdminController::class, 'exportReportExcel'])->name('reports.export.excel');
    
    // Orders Management (Online)
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [AdminController::class, 'orderDetail'])->name('orders.detail');
    
    // Settings
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::put('/settings/operasional', [AdminController::class, 'updateOperasional'])->name('settings.operasional');
    Route::put('/settings/ongkir', [AdminController::class, 'updateOngkir'])->name('settings.ongkir');
    
    // Logs
    Route::get('/logs', [AdminController::class, 'logs'])->name('logs');
});

/*
|--------------------------------------------------------------------------
| Kasir Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.check:karyawan'])->prefix('kasir')->name('kasir.')->group(function () {
    
    // Dashboard / POS
    Route::get('/dashboard', [KasirController::class, 'dashboard'])->name('dashboard');
    
    // POS - Offline Transactions
    Route::post('/transaksi', [KasirController::class, 'createTransaction'])->name('transaksi.create');
    Route::get('/transaksi/recent', [KasirController::class, 'recentTransactions'])->name('transaksi.recent');
    Route::get('/transaksi/{id}/struk', [KasirController::class, 'printReceipt'])->name('transaksi.struk');
    
    // Product Search (for POS)
    Route::get('/api/products/search', [KasirController::class, 'searchProducts'])->name('api.products.search');
    Route::get('/api/products/{id}', [KasirController::class, 'getProduct'])->name('api.products.detail');
    
    // Payment Verification (Online Orders)
    Route::get('/verifikasi', [KasirController::class, 'verifikasi'])->name('verifikasi');
    Route::get('/verifikasi/pending', [KasirController::class, 'getPendingVerifications'])->name('verifikasi.pending');
    Route::get('/verifikasi/{id}', [KasirController::class, 'getVerificationDetail'])->name('verifikasi.detail');
    Route::post('/verifikasi/{id}/approve', [KasirController::class, 'approvePayment'])->name('verifikasi.approve');
    Route::post('/verifikasi/{id}/reject', [KasirController::class, 'rejectPayment'])->name('verifikasi.reject');
    
    // Shipping / Resi
    Route::post('/pengiriman/{id_pesanan}/resi', [KasirController::class, 'inputResi'])->name('pengiriman.resi');
    Route::get('/pengiriman/pending', [KasirController::class, 'getPendingShipments'])->name('pengiriman.pending');
    
    // Reports (Personal)
    Route::get('/laporan', [KasirController::class, 'laporan'])->name('laporan');
    Route::get('/laporan/daily', [KasirController::class, 'dailyReport'])->name('laporan.daily');
    Route::get('/laporan/export', [KasirController::class, 'exportReport'])->name('laporan.export');
});

/*
|--------------------------------------------------------------------------
| Customer Service Routes (Optional)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.check:karyawan'])->prefix('cs')->name('cs.')->group(function () {
    Route::get('/dashboard', function() {
        return view('cs.dashboard');
    })->name('dashboard');
    
    // Chat / Ticket System
    Route::get('/tickets', function() {
        return view('cs.tickets');
    })->name('tickets');
});

/*
|--------------------------------------------------------------------------
| Public API Routes (No Auth Required)
|--------------------------------------------------------------------------
*/
Route::prefix('public')->name('public.')->group(function () {
    // Shipping rates
    Route::get('/ongkir', function() {
        try {
            $response = \Illuminate\Support\Facades\Http::get(env('API_BASE_URL') . '/ongkir/public');
            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to fetch shipping rates']);
        }
    })->name('ongkir');
    
    // Calculate shipping
    Route::post('/calculate-shipping', function(\Illuminate\Http\Request $request) {
        try {
            $response = \Illuminate\Support\Facades\Http::post(env('API_BASE_URL') . '/public/calculate-shipping', $request->all());
            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to calculate shipping']);
        }
    })->name('calculate-shipping');
    
    // Store status
    Route::get('/store-status', function() {
        try {
            $response = \Illuminate\Support\Facades\Http::get(env('API_BASE_URL') . '/operasional/current-status');
            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to fetch store status']);
        }
    })->name('store-status');
});

/*
|--------------------------------------------------------------------------
| Fallback Route
|--------------------------------------------------------------------------
*/
Route::fallback(function() {
    return view('errors.404');
});