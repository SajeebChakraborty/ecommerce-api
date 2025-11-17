<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderHistory extends Model
{
    use HasFactory;

    protected $fillable = ['order_id','old_status','new_status','changed_by','reason','metadata'];
    protected $casts = ['metadata' => 'array'];

    public function order() { return $this->belongsTo(Order::class); }
    public function changer() { return $this->belongsTo(User::class, 'changed_by'); }
}
