<?php

namespace App\Models\Lego;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LegoPartCategory extends Model
{
    public $timestamps = false;

    protected $table = 'lego_part_categories';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = ['id', 'name'];

    public function parts(): HasMany
    {
        return $this->hasMany(LegoPart::class, 'part_cat_id');
    }
}
