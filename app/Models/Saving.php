<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Saving extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'target_amount',
        'current_amount',
        'target_date',
        'description',
        'status',
    ];

    protected $casts = [
        'target_date'    => 'date',
        'target_amount'  => 'decimal:2',
        'current_amount' => 'decimal:2',
    ];

    // Saving MILIK satu user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Hitung progress (%) — dihitung, bukan disimpan
    public function progress(): float
    {
        if ($this->target_amount <= 0) {
            return 0;
        }
        return min(100, round(($this->current_amount / $this->target_amount) * 100, 1));
    }
}