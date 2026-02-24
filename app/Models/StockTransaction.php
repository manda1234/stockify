<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockTransaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_id',
        'user_id',
        'supplier_id',
        'type',
        'quantity',
        'date',
        'status',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isIncoming()
    {
        return $this->type === 'Masuk';
    }

    public function isOutgoing()
    {
        return $this->type === 'Keluar';
    }

    public function isPending()
    {
        return $this->status === 'Pending';
    }

    public function isAccepted()
    {
        return $this->status === 'Diterima';
    }

    public function isRejected()
    {
        return $this->status === 'Ditolak';
    }

    public function category() {
    return $this->belongsTo(Category::class);
}


public function supplier()
{
    return $this->belongsTo(Supplier::class);
}
    
}