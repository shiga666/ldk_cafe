<?php

namespace App\Services;

use App\Models\Payment;
use App\Interfaces\OrderRepositoryInterface;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentService
{
    protected $orderRepository;

    public function __construct(OrderRepositoryInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function createMidtransTransaction($orderId)
    {
        $order = $this->orderRepository->find($orderId);
        $order->load('items.product', 'user');

        $params = [
            'transaction_details' => [
                'order_id' => 'LDK-' . $order->id . '-' . time(),
                'gross_amount' => (int) $order->total_price,
            ],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
            ],
            'item_details' => $order->items->map(function ($item) {
                return [
                    'id' => $item->product_id,
                    'price' => (int) $item->price,
                    'quantity' => $item->quantity,
                    'name' => $item->product->name,
                ];
            })->toArray(),
            'callbacks' => [
                'finish' => url('/orders'),
                'unfinish' => url('/orders'),
                'error' => url('/orders'),
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        Payment::create([
            'order_id' => $order->id,
            'midtrans_transaction_id' => $params['transaction_details']['order_id'],
            'status' => 'pending',
            'payment_type' => 'midtrans',
            'gross_amount' => $order->total_price,
        ]);

        return [
            'snap_token' => $snapToken,
            'order_id' => $order->id,
        ];
    }

    public function handleCallback(array $data)
    {
        $orderId = $data['order_id'] ?? null;
        $transactionStatus = $data['transaction_status'] ?? null;
        $paymentType = $data['payment_type'] ?? null;

        $payment = Payment::where('midtrans_transaction_id', $orderId)->first();

        if (!$payment) {
            throw new \Exception('Payment not found.');
        }

        $payment->update([
            'status' => $transactionStatus,
            'payment_type' => $paymentType,
        ]);

        // Update order status based on payment status
        $orderStatus = 'pending';
        if (in_array($transactionStatus, ['capture', 'settlement'])) {
            $orderStatus = 'paid';
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'])) {
            $orderStatus = 'cancelled';
        }

        $this->orderRepository->updateStatus($payment->order_id, $orderStatus);

        return $payment;
    }
}
