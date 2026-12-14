<?php

namespace App\Models;

use Database\Factories\AttendanceEventFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttendanceEvent extends Model
{
    /** @use HasFactory<AttendanceEventFactory> */
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return ['occurred_at' => 'datetime'];
    }

    public function intern(): BelongsTo
    {
        return $this->belongsTo(Intern::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
}