<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Create Midtrans payment (generate Snap token)
     */
    public function createMidtrans(Request $request)
    {
        $request->validate(['order_id' => 'required|exists:orders,id']);

        $result = $this->paymentService->createMidtransTransaction($request->order_id);

        return response()->json([
            'success' => true,
            'message' => 'Snap token generated.',
            'data' => $result,
        ]);
    }

    /**
     * Midtrans callback/notification handler
     */
    public function callback(Request $request)
    {
        $payment = $this->paymentService->handleCallback($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Callback processed.',
            'data' => $payment,
        ]);
    }
}
