<?php

namespace App\Repositories;

use App\Models\Cart;
use App\Models\CartItem;
use App\Interfaces\CartRepositoryInterface;

class CartRepository extends BaseRepository implements CartRepositoryInterface
{
    public function __construct(Cart $model)
    {
        parent::__construct($model);
    }

    public function findByUserId($userId)
    {
        return $this->model->where('user_id', $userId)->with('items.product')->first();
    }

    public function addItem($cartId, array $itemData)
    {
        $itemData['cart_id'] = $cartId;
        return CartItem::create($itemData);
    }

    public function updateItem($itemId, array $itemData)
    {
        $item = CartItem::findOrFail($itemId);
        $item->update($itemData);
        return $item;
    }

    public function removeItem($itemId)
    {
        return CartItem::where('id', $itemId)->delete();
    }

    public function clearCart($cartId)
    {
        return CartItem::where('cart_id', $cartId)->delete();
    }
}
