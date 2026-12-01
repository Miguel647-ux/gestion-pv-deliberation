<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassRoom extends Model
{
    protected $fillable = ['external_id', 'name', 'program_id', 'level_id', 'specialty'];

    public function program(): BelongsTo { return $this->belongsTo(Program::class); }
    public function level(): BelongsTo   { return $this->belongsTo(Level::class); }
}