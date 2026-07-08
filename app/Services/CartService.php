<?php

namespace App\Services;

use App\Interfaces\CartRepositoryInterface;
use App\Models\Cart;

class CartService
{
    protected $cartRepository;

    public function __construct(CartRepositoryInterface $cartRepository)
    {
        $this->cartRepository = $cartRepository;
    }

    public function getCart($userId)
    {
        $cart = $this->cartRepository->findByUserId($userId);
        if (!$cart) {
            $cart = $this->cartRepository->create(['user_id' => $userId]);
            $cart->load('items.product');
        }
        return $cart;
    }

    public function addToCart($userId, array $data)
    {
        $cart = $this->getCart($userId);
        
        // Check if product already in cart
        $existingItem = $cart->items->where('product_id', $data['product_id'])->first();
        if ($existingItem) {
            $this->cartRepository->updateItem($existingItem->id, [
                'quantity' => $existingItem->quantity + $data['quantity']
            ]);
        } else {
            $this->cartRepository->addItem($cart->id, $data);
        }

        return $this->getCart($userId);
    }

    public function updateCartItem($userId, array $data)
    {
        $cart = $this->getCart($userId);
        $item = $cart->items->where('product_id', $data['product_id'])->first();

        if (!$item) {
            throw new \Exception('Item not found in cart.');
        }

        $this->cartRepository->updateItem($item->id, ['quantity' => $data['quantity']]);
        return $this->getCart($userId);
    }

    public function removeFromCart($userId, $productId)
    {
        $cart = $this->getCart($userId);
        $item = $cart->items->where('product_id', $productId)->first();

        if (!$item) {
            throw new \Exception('Item not found in cart.');
        }

        $this->cartRepository->removeItem($item->id);
        return $this->getCart($userId);
    }

    public function clearCart($userId)
    {
        $cart = $this->getCart($userId);
        $this->cartRepository->clearCart($cart->id);
        return $this->getCart($userId);
    }
}
