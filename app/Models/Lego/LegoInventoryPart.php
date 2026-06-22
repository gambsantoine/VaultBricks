<?php

namespace App\Models\Lego;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LegoInventoryPart extends Model
{
    public $timestamps = false;

    protected $table = 'lego_inventory_parts';

    public $incrementing = false;

    protected $primaryKey = null;

    protected $fillable = ['inventory_id', 'part_num', 'color_id', 'quantity', 'is_spare', 'img_url'];

    protected $casts = ['is_spare' => 'boolean'];

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(LegoInventory::class, 'inventory_id');
    }

    public function part(): BelongsTo
    {
        return $this->belongsTo(LegoPart::class, 'part_num', 'part_num');
    }

    public function color(): BelongsTo
    {
        return $this->belongsTo(LegoColor::class, 'color_id');
    }
}
