<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id','sku','name','slug','description','is_active','price'
    ];

     public function searchableAs()
    {
        return 'products';
    }

    public function toSearchableArray()
    {
        return [
            'name' => $this->name,
            'sku'  => $this->sku,
            'price' => $this->price,
        ];
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
}
