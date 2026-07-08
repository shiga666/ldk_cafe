<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Create order from cart (checkout)
     */
    public function store(StoreOrderRequest $request)
    {
        $order = $this->orderService->createOrder(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Order created.',
            'data' => new OrderResource($order),
        ], 201);
    }

    /**
     * Get user's orders or all orders (for admin/cashier)
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (in_array($user->role, ['superadmin', 'cashier', 'chef'])) {
            $orders = $this->orderService->getAllOrders();
        } else {
            $orders = $this->orderService->getOrdersByUser($user->id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Orders retrieved.',
            'data' => OrderResource::collection($orders),
        ]);
    }

    /**
     * Get single order
     */
    public function show($id)
    {
        $order = $this->orderService->getOrderById($id);

        return response()->json([
            'success' => true,
            'message' => 'Order retrieved.',
            'data' => new OrderResource($order),
        ]);
    }

    /**
     * Update order status (cashier/chef/admin)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:pending,paid,processing,ready,completed,cancelled',
        ]);

        $order = $this->orderService->updateOrderStatus($id, $request->status);

        return response()->json([
            'success' => true,
            'message' => 'Order status updated.',
            'data' => new OrderResource($order),
        ]);
    }
}
