<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subtotal' => (float) $this->subtotal,
            'tax' => (float) $this->tax,
            'delivery_fee' => (float) $this->delivery_fee,
            'discount' => (float) $this->discount,
            'total' => (float) $this->total,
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
        ];
    }
}
