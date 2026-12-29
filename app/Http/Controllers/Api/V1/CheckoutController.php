<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CheckoutRequest;
use App\Http\Resources\Api\OrderResource;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\JsonResponse;

class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    public function store(CheckoutRequest $request): JsonResponse
    {
        $user = $request->user();
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        $cart = $this->cartService->mergeGuestCart($request, $cart);
        $cart->load('items');

        if ($cart->items->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => ['Your cart is empty.'],
            ]);
        }

        $this->cartService->recalculate($cart);
        $cart->refresh();

        $order = DB::transaction(function () use ($request, $user, $cart) {
            $address = Address::create([
                'user_id' => $user->id,
                'full_name' => $request->validated('full_name'),
                'phone' => $request->validated('phone'),
                'email' => $request->validated('email') ?? $user->email,
                'address' => $request->validated('address'),
                'city' => $request->validated('city'),
                'area' => $request->validated('area'),
                'postal_code' => $request->validated('postal_code'),
            ]);

            $order = Order::create([
                'user_id' => $user->id,
                'address_id' => $address->id,
                'order_number' => $this->generateOrderNumber(),
                'type' => $request->validated('type', 'delivery'),
                'status' => 'pending',
                'subtotal' => $cart->subtotal,
                'delivery_fee' => $cart->delivery_fee,
                'tax' => $cart->tax,
                'discount' => $cart->discount,
                'total' => $cart->total,
                'payment_method' => $request->validated('payment_method'),
                'payment_status' => 'pending',
                'delivery_instructions' => $request->validated('delivery_instructions'),
            ]);

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'options' => $item->options,
                    'special_instructions' => $item->special_instructions,
                ]);
            }

            $cart->items()->delete();
            $cart->delete();

            return $order;
        });

        $order->load(['address', 'items.product']);

        $resource = new OrderResource($order);
        $resource->additional(['message' => 'Order placed successfully']);
        return $resource->response($request)->setStatusCode(201);
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(8));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
