<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TopupMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'topup_id',
        'name',
        'type',
    ];

    public function topup(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Topup::class);
    }
}