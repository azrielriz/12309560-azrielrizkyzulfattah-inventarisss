<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lending extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'name',
        'keterangan',
        'date',
        'total_lent',
        'returned',
        'return_date',
        'user_name',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
