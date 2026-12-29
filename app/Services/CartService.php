<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductAddon;
use App\Models\ProductOption;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartService
{
    public function resolve(Request $request): array
    {
        if ($request->user()) {
            $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
            return [$cart, null];
        }

        $key = $request->header('X-Cart-Key');
        if (!$key) {
            $key = Str::random(40);
        }

        $cart = Cart::firstOrCreate(['session_id' => $key]);
        return [$cart, $key];
    }

    public function add(Cart $cart, Product $product, array $data): CartItem
    {
        $optionIds = $data['options'] ?? [];
        $addonIds = $data['addons'] ?? [];

        $options = ProductOption::where('product_id', $product->id)
            ->whereIn('id', $optionIds)
            ->get();
        $addons = ProductAddon::where('product_id', $product->id)
            ->whereIn('id', $addonIds)
            ->get();

        $optionAdjustment = (float) $options->sum('price_adjustment');
        $addonTotal = (float) $addons->sum('price');
        $unitPrice = (float) ($product->discount_price ?? $product->price);
        $price = $unitPrice + $optionAdjustment + $addonTotal;

        $item = $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => $data['quantity'],
            'price' => $price,
            'options' => [
                'options' => $options->map(fn (ProductOption $option) => [
                    'id' => $option->id,
                    'name' => $option->name,
                    'value' => $option->value,
                    'price_adjustment' => (float) $option->price_adjustment,
                ])->values()->all(),
                'addons' => $addons->map(fn (ProductAddon $addon) => [
                    'id' => $addon->id,
                    'name' => $addon->name,
                    'price' => (float) $addon->price,
                ])->values()->all(),
            ],
            'special_instructions' => $data['special_instructions'] ?? null,
        ]);

        $this->recalculate($cart);
        return $item;
    }

    public function recalculate(Cart $cart): void
    {
        $subtotal = (float) $cart->items()->get()->sum(
            fn (CartItem $item) => (float) $item->price * $item->quantity
        );

        $tax = 0.0;
        $deliveryFee = $subtotal > 0 ? 100.0 : 0.0;
        $discount = (float) $cart->discount;
        $cart->update([
            'subtotal' => $subtotal,
            'tax' => $tax,
            'delivery_fee' => $deliveryFee,
            'total' => $subtotal + $tax + $deliveryFee - $discount,
        ]);
    }

    public function mergeGuestCart(Request $request, Cart $userCart): ?Cart
    {
        $key = $request->header('X-Cart-Key');
        if (!$key) {
            return $userCart;
        }

        $guestCart = Cart::where('session_id', $key)->first();
        if (!$guestCart || $guestCart->id === $userCart->id) {
            return $userCart;
        }

        foreach ($guestCart->items as $item) {
            $userCart->items()->create([
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'options' => $item->options,
                'special_instructions' => $item->special_instructions,
            ]);
        }

        $guestCart->items()->delete();
        $guestCart->delete();
        $this->recalculate($userCart);
        return $userCart;
    }
}
