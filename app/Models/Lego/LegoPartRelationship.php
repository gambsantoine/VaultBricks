<?php

namespace App\Models\Lego;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LegoPartRelationship extends Model
{
    public $timestamps = false;

    protected $table = 'lego_part_relationships';

    public $incrementing = false;

    protected $primaryKey = null;

    protected $fillable = ['rel_type', 'child_part_num', 'parent_part_num'];

    public function childPart(): BelongsTo
    {
        return $this->belongsTo(LegoPart::class, 'child_part_num', 'part_num');
    }

    public function parentPart(): BelongsTo
    {
        return $this->belongsTo(LegoPart::class, 'parent_part_num', 'part_num');
    }
}
