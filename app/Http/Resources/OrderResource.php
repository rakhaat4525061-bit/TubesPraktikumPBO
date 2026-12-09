<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customer_name' => $this->customer_name,
            'pickup_date' => (string) $this->pickup_date,
            'status' => $this->status->value,
            'total' => $this->total,
            'items' => $this->items->map(fn ($i) => [
                'product_name' => $i->product_name,
                'price' => $i->price,
                'qty' => $i->qty,
            ])->values(),
        ];
    }
}