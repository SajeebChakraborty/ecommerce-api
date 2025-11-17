<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = ['order_id','payment_type','amount','status','transaction_id','data'];
    protected $casts = ['data' => 'array'];

    public function order() { return $this->belongsTo(Order::class); }
}
