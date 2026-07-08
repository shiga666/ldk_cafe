<?php

namespace App\Repositories;

use App\Models\Order;
use App\Interfaces\OrderRepositoryInterface;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    public function __construct(Order $model)
    {
        parent::__construct($model);
    }

    public function findByUserId($userId)
    {
        return $this->model->where('user_id', $userId)->with('items.product')->get();
    }

    public function updateStatus($orderId, $status)
    {
        $order = $this->find($orderId);
        $order->update(['status' => $status]);
        return $order;
    }
}
