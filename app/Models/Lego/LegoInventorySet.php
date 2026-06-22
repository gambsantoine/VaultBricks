<?php

namespace App\Models\Lego;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LegoInventorySet extends Model
{
    public $timestamps = false;

    protected $table = 'lego_inventory_sets';

    public $incrementing = false;

    protected $primaryKey = null;

    protected $fillable = ['inventory_id', 'set_num', 'quantity'];

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(LegoInventory::class, 'inventory_id');
    }

    public function set(): BelongsTo
    {
        return $this->belongsTo(LegoSet::class, 'set_num', 'set_num');
    }
}
