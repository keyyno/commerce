<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\LoginController;
use App\Http\Controllers\auth\ForgotPasswordController;
use App\Http\Controllers\auth\BackendForgotPasswordController;
use App\Http\Controllers\auth\GoogleController;
use App\Http\Controllers\Staff\StaffDashboardController;
use App\Http\Controllers\Staff\StaffOrderController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminStaffController;
use App\Http\Controllers\Admin\AdminRevenueController;
use App\Http\Controllers\User\ShopController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\AddressController;
use App\Http\Controllers\User\DashboardController;



/*
|--------------------------------------------------------------------------
| User Login
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [LoginController::class, 'loginUser']);

/*
|--------------------------------------------------------------------------
| Google OAuth
|--------------------------------------------------------------------------
*/
Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');


/*
|--------------------------------------------------------------------------
| Admin & Staff Login (Backend)
|--------------------------------------------------------------------------
*/

Route::get('/backend/login', 
    [LoginController::class, 'showBackendLogin']
)->name('backend.login');

Route::post('/backend/login', 
    [LoginController::class, 'loginBackend']
);

/*
|--------------------------------------------------------------------------
| Register
|--------------------------------------------------------------------------
*/

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [LoginController::class, 'register']);

/*
|--------------------------------------------------------------------------
| Forgot Password
|--------------------------------------------------------------------------
*/

Route::get('/forgot-password', 
    [ForgotPasswordController::class, 'showEmailForm']
)->name('forgot.password');

Route::post('/forgot-password', 
    [ForgotPasswordController::class, 'sendPin']
);

Route::get('/verify-pin', 
    [ForgotPasswordController::class, 'showPinForm']
)->name('verify.pin');

Route::post('/verify-pin', 
    [ForgotPasswordController::class, 'verifyPin']
);

Route::get('/reset-password', 
    [ForgotPasswordController::class, 'showResetForm']
)->name('reset.password');

Route::post('/reset-password', 
    [ForgotPasswordController::class, 'resetPassword']
);

/*
|--------------------------------------------------------------------------
| Backend Forgot Password
|--------------------------------------------------------------------------
*/

Route::prefix('backend')->group(function () {

    Route::get('/forgot-password',
        [BackendForgotPasswordController::class, 'showEmailForm']
    )->name('backend.forgot.password');

    Route::post('/forgot-password',
        [BackendForgotPasswordController::class, 'sendPin']
    );

    Route::get('/verify-pin',
        [BackendForgotPasswordController::class, 'showPinForm']
    )->name('backend.verify.pin');

    Route::post('/verify-pin',
        [BackendForgotPasswordController::class, 'verifyPin']
    );

    Route::get('/reset-password',
        [BackendForgotPasswordController::class, 'showResetForm']
    )->name('backend.reset.password');

    Route::post('/reset-password',
        [BackendForgotPasswordController::class, 'resetPassword']
    );
});


/*
|--------------------------------------------------------------------------
| Public / User Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{product}', [ShopController::class, 'show'])->name('product.show');

// User Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('user.dashboard');

// Authenticated user routes
Route::middleware('auth')->prefix('user')->name('user.')->group(function () {

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/payment', [OrderController::class, 'uploadPayment'])->name('orders.payment');
    Route::post('/orders/{order}/delivery', [OrderController::class, 'confirmDelivery'])->name('orders.delivery');
    Route::post('/orders/{order}/refund', [OrderController::class, 'requestRefund'])->name('orders.refund');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Profile & Addresses
    Route::get('/profile', [AddressController::class, 'index'])->name('profile');
    Route::post('/address', [AddressController::class, 'store'])->name('address.store');
    Route::put('/address/{address}', [AddressController::class, 'update'])->name('address.update');
    Route::delete('/address/{address}', [AddressController::class, 'destroy'])->name('address.destroy');
    Route::patch('/address/{address}/default', [AddressController::class, 'setDefault'])->name('address.default');
});


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {

        // Dashboard with real data
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
             ->name('dashboard');

        // Products CRUD
        Route::resource('products', AdminProductController::class);

        // Orders management
        Route::get('/orders', [AdminOrderController::class, 'index'])
             ->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
             ->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
             ->name('orders.updateStatus');

        // Staff management
        Route::resource('staff', AdminStaffController::class);
        Route::patch('staff/{staff}/toggle-status',
            [AdminStaffController::class, 'toggleStatus']
        )->name('staff.toggle');

        // Revenue / Pendapatan
        Route::get('/revenue', [AdminRevenueController::class, 'index'])
             ->name('revenue.index');
    });

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->name('logout'); 

/*
|--------------------------------------------------------------------------
| Staff Routes
|--------------------------------------------------------------------------
*/
Route::prefix('staff')
    ->name('staff.')
    ->middleware('auth')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [StaffDashboardController::class, 'index'])
             ->name('dashboard');

        // Manage Transaction
        Route::get('/transactions', [StaffOrderController::class, 'transactions'])
             ->name('transactions');

        // View Products (read-only)
        Route::get('/products', [StaffOrderController::class, 'products'])
             ->name('products');

        // Incoming Orders
        Route::get('/incoming', [StaffOrderController::class, 'incoming'])
             ->name('incoming');

        // Verify Payment
        Route::get('/verify', [StaffOrderController::class, 'verify'])
             ->name('verify');
        Route::patch('/verify/{order}/confirm', [StaffOrderController::class, 'confirmPayment'])
             ->name('verify.confirm');
        Route::patch('/verify/{order}/reject', [StaffOrderController::class, 'rejectPayment'])
             ->name('verify.reject');

        // Update Order
        Route::get('/update-order', [StaffOrderController::class, 'updateOrder'])
             ->name('update-order');

        // Order Detail
        Route::get('/order/{order}', [StaffOrderController::class, 'showOrder'])
             ->name('order.show');
        Route::patch('/order/{order}/status', [StaffOrderController::class, 'updateStatus'])
             ->name('order.updateStatus');

        // Process Shipment
        Route::get('/shipment', [StaffOrderController::class, 'shipment'])
             ->name('shipment');
        Route::patch('/shipment/{order}', [StaffOrderController::class, 'shipOrder'])
             ->name('shipment.ship');

        // Verify Delivery (bukti penerimaan barang)
        Route::get('/verify-delivery', [StaffOrderController::class, 'verifyDelivery'])
             ->name('verify-delivery');
        Route::patch('/verify-delivery/{order}/confirm', [StaffOrderController::class, 'confirmDelivery'])
             ->name('verify-delivery.confirm');
        Route::patch('/verify-delivery/{order}/reject', [StaffOrderController::class, 'rejectDelivery'])
             ->name('verify-delivery.reject');

        // Refund Management
        Route::get('/refunds', [StaffOrderController::class, 'refunds'])
             ->name('refunds');
        Route::patch('/refunds/{order}/approve', [StaffOrderController::class, 'approveRefund'])
             ->name('refunds.approve');
        Route::patch('/refunds/{order}/reject', [StaffOrderController::class, 'rejectRefund'])
             ->name('refunds.reject');

        // Report
        Route::get('/report', [StaffOrderController::class, 'report'])
             ->name('report');
        Route::get('/report/export-pdf', [StaffOrderController::class, 'exportPdf'])
             ->name('report.pdf');
    });
