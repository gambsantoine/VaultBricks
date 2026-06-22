<?php

namespace App\Models;

use App\Models\Lego\LegoMinifig;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserMinifig extends Model
{
    protected $fillable = ['user_id', 'fig_num', 'quantity', 'notes'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function minifig(): BelongsTo
    {
        return $this->belongsTo(LegoMinifig::class, 'fig_num', 'fig_num');
    }
}
