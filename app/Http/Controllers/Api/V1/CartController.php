<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AddCartItemRequest;
use App\Http\Requests\Api\UpdateCartItemRequest;
use App\Http\Resources\Api\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    public function show(Request $request): CartResource
    {
        [$cart, $key] = $this->cartService->resolve($request);
        $cart->load('items.product');

        $resource = new CartResource($cart);
        $resource->additional(['cart_key' => $key]);
        return $resource;
    }

    public function store(AddCartItemRequest $request): JsonResponse
    {
        [$cart, $key] = $this->cartService->resolve($request);
        $product = Product::where('status', true)->findOrFail(
            $request->validated('product_id')
        );

        $this->cartService->add($cart, $product, $request->validated());
        $cart->refresh()->load('items.product');

        $resource = new CartResource($cart);
        $resource->additional([
            'cart_key' => $key,
            'message' => 'Item added to cart',
        ]);
        return $resource->response($request)->setStatusCode(201);
    }

    public function update(UpdateCartItemRequest $request, CartItem $item): CartResource
    {
        [$cart] = $this->cartService->resolve($request);

        abort_if($item->cart_id !== $cart->id, 404, 'Cart item not found');

        $item->update(['quantity' => $request->validated('quantity')]);
        $this->cartService->recalculate($cart);
        $cart->refresh()->load('items.product');

        return new CartResource($cart);
    }

    public function destroy(Request $request, CartItem $item): CartResource
    {
        [$cart] = $this->cartService->resolve($request);

        abort_if($item->cart_id !== $cart->id, 404, 'Cart item not found');

        $item->delete();
        $this->cartService->recalculate($cart);
        $cart->refresh()->load('items.product');

        return new CartResource($cart);
    }

    public function clear(Request $request): JsonResponse
    {
        [$cart] = $this->cartService->resolve($request);
        $cart->items()->delete();
        $this->cartService->recalculate($cart);

        return response()->json(['message' => 'Cart cleared']);
    }
}
