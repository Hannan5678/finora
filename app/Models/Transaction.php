<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'type',
        'amount',
        'description',
        'date',
        'payment_method',
        'notes',
    ];

    protected $casts = [
        'date'   => 'date',
        'amount' => 'decimal:2',
    ];

    // Transaksi MILIK satu user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Transaksi MILIK satu kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}