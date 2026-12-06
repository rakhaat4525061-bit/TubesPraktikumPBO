<?php
namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['customer_name', 'pickup_date', 'total', 'status'];
    protected $casts = ['status' => OrderStatus::class];
    protected $attributes = ['status' => 'baru'];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}