<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'supplier_id',
        'stock',
        'price',
        'description',
    ];

    // Relasi ke Category (satu item milik satu kategori)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke Supplier (satu item milik satu supplier)
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
