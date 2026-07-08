<?php

namespace App\Services;

use App\Interfaces\OrderRepositoryInterface;
use App\Interfaces\CartRepositoryInterface;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderService
{
    protected $orderRepository;
    protected $cartRepository;

    public function __construct(
        OrderRepositoryInterface $orderRepository,
        CartRepositoryInterface $cartRepository
    ) {
        $this->orderRepository = $orderRepository;
        $this->cartRepository = $cartRepository;
    }

    public function createOrder($user, array $data)
    {
        $cart = $this->cartRepository->findByUserId($user->id);

        if (!$cart || $cart->items->isEmpty()) {
            throw new \Exception('Cart is empty.');
        }

        return DB::transaction(function () use ($user, $cart, $data) {
            $totalPrice = $cart->items->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });

            $order = $this->orderRepository->create([
                'user_id' => $user->id,
                'total_price' => $totalPrice,
                'status' => 'pending',
                'payment_method' => $data['payment_method'] ?? 'midtrans',
                'customer_name' => $data['customer_name'] ?? null,
                'table_number' => $data['table_number'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($cart->items as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->product->price,
                ]);
            }

            // Clear cart after checkout
            $this->cartRepository->clearCart($cart->id);

            return $order->load('items.product');
        });
    }

    public function getAllOrders()
    {
        return $this->orderRepository->all()->load('items.product', 'user');
    }

    public function getOrdersByUser($userId)
    {
        return $this->orderRepository->findByUserId($userId);
    }

    public function getOrderById($id)
    {
        return $this->orderRepository->find($id)->load('items.product', 'user', 'payment');
    }

    public function updateOrderStatus($orderId, $status)
    {
        return $this->orderRepository->updateStatus($orderId, $status);
    }
}
