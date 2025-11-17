<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid','user_id','vendor_id','status','total_amount','tax','shipping_cost','metadata'
    ];

    protected $casts = [
        'metadata' => 'array'
    ];

    protected static function booted()
    {
        static::creating(function ($order) {
            $order->uuid = $order->uuid ?? (string) Str::uuid();
        });
    }

    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function histories() { return $this->hasMany(OrderHistory::class); }
}
