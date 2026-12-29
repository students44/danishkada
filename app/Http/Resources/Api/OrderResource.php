<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'type' => $this->type,
            'status' => $this->status,
            'subtotal' => (float) $this->subtotal,
            'delivery_fee' => (float) $this->delivery_fee,
            'tax' => (float) $this->tax,
            'discount' => (float) $this->discount,
            'total' => (float) $this->total,
            'payment_method' => $this->payment_method,
            'payment_status' => $this->payment_status,
            'delivery_instructions' => $this->delivery_instructions,
            'address' => $this->whenLoaded('address', fn () => $this->address),
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => [
                'id' => $item->id,
                'quantity' => $item->quantity,
                'price' => (float) $item->price,
                'line_total' => (float) $item->price * $item->quantity,
                'options' => $item->options,
                'special_instructions' => $item->special_instructions,
                'product' => $item->relationLoaded('product') && $item->product
                    ? new ProductResource($item->product)
                    : null,
            ])),
            'created_at' => $this->created_at,
        ];
    }
}
