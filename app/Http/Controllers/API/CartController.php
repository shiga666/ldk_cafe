<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Http\Resources\CartResource;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Get current user's cart
     */
    public function index(Request $request)
    {
        $cart = $this->cartService->getCart($request->user()->id);

        return response()->json([
            'success' => true,
            'message' => 'Cart retrieved.',
            'data' => new CartResource($cart),
        ]);
    }

    /**
     * Add item to cart
     */
    public function add(AddToCartRequest $request)
    {
        $cart = $this->cartService->addToCart(
            $request->user()->id,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Item added to cart.',
            'data' => new CartResource($cart),
        ]);
    }

    /**
     * Update cart item quantity
     */
    public function update(UpdateCartRequest $request)
    {
        $cart = $this->cartService->updateCartItem(
            $request->user()->id,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Cart updated.',
            'data' => new CartResource($cart),
        ]);
    }

    /**
     * Remove item from cart
     */
    public function remove(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $cart = $this->cartService->removeFromCart(
            $request->user()->id,
            $request->product_id
        );

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart.',
            'data' => new CartResource($cart),
        ]);
    }

    /**
     * Clear all items from cart
     */
    public function clear(Request $request)
    {
        $cart = $this->cartService->clearCart($request->user()->id);

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared.',
            'data' => new CartResource($cart),
        ]);
    }
}
