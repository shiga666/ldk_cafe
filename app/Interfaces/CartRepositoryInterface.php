<?php

namespace App\Interfaces;

interface CartRepositoryInterface extends BaseRepositoryInterface
{
    public function findByUserId($userId);
    public function addItem($cartId, array $itemData);
    public function updateItem($itemId, array $itemData);
    public function removeItem($itemId);
    public function clearCart($cartId);
}
