<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'midtrans_transaction_id' => $this->midtrans_transaction_id,
            'status' => $this->status,
            'payment_type' => $this->payment_type,
            'gross_amount' => $this->gross_amount,
            'created_at' => $this->created_at,
        ];
    }
}
