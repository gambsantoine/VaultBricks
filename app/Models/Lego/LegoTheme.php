<?php

namespace App\Models\Lego;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LegoTheme extends Model
{
    public $timestamps = false;

    protected $table = 'lego_themes';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = ['id', 'name', 'parent_id'];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(LegoTheme::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(LegoTheme::class, 'parent_id');
    }

    public function sets(): HasMany
    {
        return $this->hasMany(LegoSet::class, 'theme_id');
    }
}
