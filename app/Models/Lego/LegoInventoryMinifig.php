<?php

namespace App\Models\Lego;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LegoInventoryMinifig extends Model
{
    public $timestamps = false;

    protected $table = 'lego_inventory_minifigs';

    public $incrementing = false;

    protected $primaryKey = null;

    protected $fillable = ['inventory_id', 'fig_num', 'quantity'];

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(LegoInventory::class, 'inventory_id');
    }

    public function minifig(): BelongsTo
    {
        return $this->belongsTo(LegoMinifig::class, 'fig_num', 'fig_num');
    }
}
