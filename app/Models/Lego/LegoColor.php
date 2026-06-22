<?php

namespace App\Models\Lego;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LegoColor extends Model
{
    public $timestamps = false;

    protected $table = 'lego_colors';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = ['id', 'name', 'rgb', 'is_trans'];

    protected $casts = ['is_trans' => 'boolean'];

    public function elements(): HasMany
    {
        return $this->hasMany(LegoElement::class, 'color_id');
    }
}
