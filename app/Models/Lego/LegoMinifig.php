<?php

namespace App\Models\Lego;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LegoMinifig extends Model
{
    public $timestamps = false;

    protected $table = 'lego_minifigs';

    protected $primaryKey = 'fig_num';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['fig_num', 'name', 'num_parts', 'img_url'];

    public function inventoryMinifigs(): HasMany
    {
        return $this->hasMany(LegoInventoryMinifig::class, 'fig_num', 'fig_num');
    }
}
