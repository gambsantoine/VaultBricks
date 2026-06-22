<?php

namespace App\Models;

use App\Models\Lego\LegoColor;
use App\Models\Lego\LegoPart;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPart extends Model
{
    protected $fillable = ['user_id', 'part_num', 'color_id', 'quantity', 'notes'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function legoPart(): BelongsTo
    {
        return $this->belongsTo(LegoPart::class, 'part_num', 'part_num');
    }

    public function color(): BelongsTo
    {
        return $this->belongsTo(LegoColor::class, 'color_id');
    }
}
