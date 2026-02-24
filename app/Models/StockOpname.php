<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'stock_before',
        'stock_after',
        'difference',
        'date',
    ];

    protected $dates = [
        'date',
    ];

    // Relasi ke produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relasi ke user yang melakukan opname
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Hitung selisih stok otomatis
    public function setDifferenceAttribute($value)
    {
        $this->attributes['difference'] = $this->stock_after - $this->stock_before;
    }
}
