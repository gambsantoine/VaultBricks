<?php

namespace App\Models;

use App\Models\Lego\LegoSet;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSet extends Model
{
    protected $fillable = ['user_id', 'set_num', 'quantity', 'notes', 'acquired_at'];

    protected $casts = ['acquired_at' => 'date'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function legoSet(): BelongsTo
    {
        return $this->belongsTo(LegoSet::class, 'set_num', 'set_num');
    }
}
