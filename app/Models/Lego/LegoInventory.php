<?php

namespace App\Models\Lego;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LegoInventory extends Model
{
    public $timestamps = false;

    protected $table = 'lego_inventories';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = ['id', 'version', 'set_num'];

    public function parts(): HasMany
    {
        return $this->hasMany(LegoInventoryPart::class, 'inventory_id');
    }

    public function sets(): HasMany
    {
        return $this->hasMany(LegoInventorySet::class, 'inventory_id');
    }

    public function minifigs(): HasMany
    {
        return $this->hasMany(LegoInventoryMinifig::class, 'inventory_id');
    }
}
