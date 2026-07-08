<?php

namespace App\Interfaces;

interface OrderRepositoryInterface extends BaseRepositoryInterface
{
    public function findByUserId($userId);
    public function updateStatus($orderId, $status);
}
