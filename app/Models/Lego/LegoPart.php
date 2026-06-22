<?php

namespace App\Models\Lego;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LegoPart extends Model
{
    public $timestamps = false;

    protected $table = 'lego_parts';

    protected $primaryKey = 'part_num';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['part_num', 'name', 'part_cat_id', 'part_material'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(LegoPartCategory::class, 'part_cat_id');
    }

    public function elements(): HasMany
    {
        return $this->hasMany(LegoElement::class, 'part_num');
    }

    public function inventoryParts(): HasMany
    {
        return $this->hasMany(LegoInventoryPart::class, 'part_num');
    }
}
