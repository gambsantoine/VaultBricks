<?php

namespace App\Models\Lego;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LegoElement extends Model
{
    public $timestamps = false;

    protected $table = 'lego_elements';

    protected $primaryKey = 'element_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['element_id', 'part_num', 'color_id', 'design_id'];

    public function part(): BelongsTo
    {
        return $this->belongsTo(LegoPart::class, 'part_num', 'part_num');
    }

    public function color(): BelongsTo
    {
        return $this->belongsTo(LegoColor::class, 'color_id');
    }
}
