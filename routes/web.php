<?php

use Illuminate\Support\Facades\Route;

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

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('home');
});

Route::get('/menu', function () {
    $products = Product::all();
    return view('menu', compact('products'));
});

// Auth Views
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
});

// Login Logic
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        
        $user = Auth::user();
        if (in_array($user->role, ['superadmin', 'cashier', 'chef'])) {
            return redirect()->intended('/dashboard/admin');
        }
        
        return redirect()->intended('/');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
});

// Logout Logic
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
});

// Checkout Page
Route::middleware(['auth'])->get('/checkout', function () {
    return view('checkout');
});

// My Orders
Route::middleware(['auth'])->get('/orders', function () {
    if (Auth::user()->email === 'universal@ldkcafe.com') {
        $latestOrder = Order::with(['items.product', 'payment'])->where('user_id', Auth::id())->orderBy('created_at', 'desc')->first();
        return view('orders.thankyou', compact('latestOrder'));
    }
    $orders = Order::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
    return view('orders.index', compact('orders'));
});

// Printable Invoice Route
Route::middleware(['auth'])->get('/orders/{id}/invoice', function ($id) {
    $order = Order::with(['items.product', 'user', 'payment'])->findOrFail($id);
    
    // Authorization Check
    $user = Auth::user();
    if ($order->user_id !== $user->id && !in_array($user->role, ['superadmin', 'cashier', 'chef'])) {
        abort(403, 'Unauthorized action.');
    }
    
    return view('orders.invoice', compact('order'));
})->name('orders.invoice');

use App\Http\Controllers\DashboardController;

// Dashboard Routes (Protected with Role Middleware)
Route::middleware(['auth', 'role:superadmin,cashier,chef'])->prefix('dashboard')->group(function () {
    
    // Admin Overview
    Route::get('/admin', [DashboardController::class, 'admin']);

    // Cashier View
    Route::get('/cashier', [DashboardController::class, 'cashier']);

    // POS View & Checkout
    Route::get('/pos', [DashboardController::class, 'pos']);
    Route::post('/pos/order', [DashboardController::class, 'posOrder']);

    // Kitchen View & API
    Route::get('/kitchen', [DashboardController::class, 'kitchen'])->middleware('role:superadmin,chef');
    Route::get('/api/kitchen/orders', [DashboardController::class, 'getKitchenOrders'])->middleware('role:superadmin,chef');

    // Process Cash Payment & General Status Updates
    Route::post('/orders/{id}/pay', [DashboardController::class, 'updateOrderStatus']);
    Route::post('/orders/{id}/status', [DashboardController::class, 'updateOrderStatus']);

    // Superadmin Specific Routes
    Route::middleware(['role:superadmin'])->group(function () {
        // Products CRUD
        Route::get('/products', [DashboardController::class, 'products']);
        Route::post('/products', [DashboardController::class, 'storeProduct']);
        Route::post('/products/{id}/update', [DashboardController::class, 'updateProduct']);
        Route::delete('/products/{id}', [DashboardController::class, 'deleteProduct']);

        // Users CRUD
        Route::get('/users', [DashboardController::class, 'users']);
        Route::post('/users', [DashboardController::class, 'storeUser']);
        Route::post('/users/{id}/update', [DashboardController::class, 'updateUser']);
        Route::delete('/users/{id}', [DashboardController::class, 'deleteUser']);

        // Reviews Management
        Route::get('/reviews', [DashboardController::class, 'reviews']);
        Route::delete('/reviews/{id}', [DashboardController::class, 'deleteReview']);
    });
});
