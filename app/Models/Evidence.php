<?php

namespace App\Models;

use Database\Factories\EvidenceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evidence extends Model
{
    /** @use HasFactory<EvidenceFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'evidence';

    protected function casts(): array
    {
        return ['captured_at' => 'datetime'];
    }

    public function intern(): BelongsTo
    {
        return $this->belongsTo(Intern::class);
    }
}