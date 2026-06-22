<?php

namespace App\Models\Lego;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LegoSet extends Model
{
    public $timestamps = false;

    protected $table = 'lego_sets';

    protected $primaryKey = 'set_num';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['set_num', 'name', 'year', 'theme_id', 'num_parts', 'img_url'];

    public function theme(): BelongsTo
    {
        return $this->belongsTo(LegoTheme::class, 'theme_id');
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(LegoInventory::class, 'set_num', 'set_num');
    }
}
