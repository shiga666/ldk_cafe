<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Services\OrderService;
use App\Services\UserService;
use App\Services\ReviewService;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected $productService;
    protected $orderService;
    protected $userService;
    protected $reviewService;

    public function __construct(
        ProductService $productService,
        OrderService $orderService,
        UserService $userService,
        ReviewService $reviewService
    ) {
        $this->productService = $productService;
        $this->orderService = $orderService;
        $this->userService = $userService;
        $this->reviewService = $reviewService;
    }

    /**
     * Admin Overview
     */
    public function admin()
    {
        $stats = [
            'total_sales' => Order::where('status', 'paid')->sum('total_price'),
            'orders_count' => Order::count(),
            'products_count' => Product::count(),
            'users_count' => User::count(),
            'avg_rating' => Review::avg('rating') ?: 0,
            'reviews_count' => Review::count(),
        ];

        // Fetch recent orders
        $recentOrders = Order::with('user')->orderBy('created_at', 'desc')->take(5)->get();

        // Fetch low stock products
        $lowStockProducts = Product::where('stock', '<', 15)->orderBy('stock', 'asc')->take(5)->get();

        // Monthly sales data for chart
        $salesData = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_price) as total')
        )
        ->where('status', 'paid')
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->take(7)
        ->get();

        return view('dashboard.admin', compact('stats', 'recentOrders', 'lowStockProducts', 'salesData'));
    }

    /**
     * Cashier View (Active Orders)
     */
    public function cashier()
    {
        $orders = Order::with(['user', 'items.product'])->orderBy('created_at', 'desc')->get();
        return view('dashboard.cashier', compact('orders'));
    }

    /**
     * POS View
     */
    public function pos()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('dashboard.pos', compact('products'));
    }

    /**
     * Process POS Order
     */
    public function posOrder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'customer_name' => 'nullable|string|max:100',
            'table_number' => 'nullable|string|max:20',
        ]);

        $user = auth()->user();

        // Find or create cart for this user
        $cart = \App\Models\Cart::firstOrCreate(['user_id' => $user->id]);

        // Clear existing items in cart
        \App\Models\CartItem::where('cart_id', $cart->id)->delete();

        // Add POS items
        foreach ($request->items as $item) {
            // Check stock
            $product = Product::findOrFail($item['id']);
            if ($product->stock < $item['qty']) {
                return response()->json([
                    'success' => false,
                    'message' => "Insufficient stock for product: {$product->name}"
                ], 422);
            }

            \App\Models\CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $item['id'],
                'quantity' => $item['qty'],
            ]);

            // Deduct stock
            $product->decrement('stock', $item['qty']);
        }

        // Create order via OrderService
        $order = $this->orderService->createOrder($user, [
            'payment_method' => 'cash',
            'customer_name' => $request->customer_name ?? 'Walk-in Customer',
            'table_number' => $request->table_number,
        ]);

        // Mark as paid immediately for cash checkout
        $this->orderService->updateOrderStatus($order->id, 'paid');

        return response()->json([
            'success' => true,
            'message' => 'POS order created and completed successfully!',
            'order_id' => $order->id
        ]);
    }

    /**
     * Update Order Status
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:pending,paid,processing,ready,completed,cancelled',
        ]);

        $this->orderService->updateOrderStatus($id, $request->status);

        return back()->with('success', 'Order status updated successfully.');
    }

    /**
     * Products List
     */
    public function products()
    {
        $products = $this->productService->getAllProducts();
        return view('dashboard.products', compact('products'));
    }

    /**
     * Store Product
     */
    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_url' => 'nullable|url',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            // Ensure directory exists
            if (!file_exists(public_path('uploads/products'))) {
                mkdir(public_path('uploads/products'), 0755, true);
            }
            $file->move(public_path('uploads/products'), $filename);
            $data['image'] = '/uploads/products/' . $filename;
        } elseif (!empty($data['image_url'])) {
            $data['image'] = $data['image_url'];
        } else {
            $data['image'] = 'https://images.unsplash.com/photo-1541167760496-162955ed8a9f?auto=format&fit=crop&q=80&w=400';
        }

        unset($data['image_url']);

        $this->productService->createProduct($data);

        return back()->with('success', 'Product created successfully.');
    }

    /**
     * Update Product
     */
    public function updateProduct(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_url' => 'nullable|url',
        ]);

        $product = $this->productService->getProductById($id);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            // Ensure directory exists
            if (!file_exists(public_path('uploads/products'))) {
                mkdir(public_path('uploads/products'), 0755, true);
            }
            $file->move(public_path('uploads/products'), $filename);
            $data['image'] = '/uploads/products/' . $filename;
        } elseif (!empty($data['image_url'])) {
            $data['image'] = $data['image_url'];
        } else {
            $data['image'] = $product->image;
        }

        unset($data['image_url']);

        $this->productService->updateProduct($id, $data);

        return back()->with('success', 'Product updated successfully.');
    }

    /**
     * Delete Product
     */
    public function deleteProduct($id)
    {
        $this->productService->deleteProduct($id);
        return back()->with('success', 'Product deleted successfully.');
    }

    /**
     * Users List
     */
    public function users()
    {
        $users = $this->userService->getAllUsers();
        return view('dashboard.users', compact('users'));
    }

    /**
     * Store User
     */
    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|string|in:superadmin,cashier,chef,member',
        ]);

        $this->userService->createUser($data);

        return back()->with('success', 'User registered successfully.');
    }

    /**
     * Update User
     */
    public function updateUser(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|string|in:superadmin,cashier,chef,member',
        ]);

        $this->userService->updateUser($id, $data);

        return back()->with('success', 'User updated successfully.');
    }

    /**
     * Delete User
     */
    public function deleteUser($id)
    {
        $user = $this->userService->getUserById($id);
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'You cannot delete yourself!']);
        }

        $this->userService->deleteUser($id);
        return back()->with('success', 'User deleted successfully.');
    }

    /**
     * Reviews List
     */
    public function reviews()
    {
        $reviews = $this->reviewService->getAllReviews();
        return view('dashboard.reviews', compact('reviews'));
    }

    /**
     * Delete Review
     */
    public function deleteReview($id)
    {
        $this->reviewService->deleteReview($id);
        return back()->with('success', 'Review deleted successfully.');
    }

    /**
     * Kitchen View
     */
    public function kitchen()
    {
        return view('dashboard.kitchen');
    }

    /**
     * Get active kitchen orders JSON
     */
    public function getKitchenOrders()
    {
        $orders = Order::with(['user', 'items.product'])
            ->whereIn('status', ['paid', 'processing'])
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }
}
