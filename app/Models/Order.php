<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'rice_product_id',
        'quantity',
        'total_amount',
        'status',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function riceProduct(): BelongsTo
    {
        return $this->belongsTo(RiceProduct::class, 'rice_product_id');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
