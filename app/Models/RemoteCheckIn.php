<?php

namespace App\Models;

use Database\Factories\RemoteCheckInFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RemoteCheckIn extends Model
{
    /** @use HasFactory<RemoteCheckInFactory> */
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'distance_meters' => 'float',
            'occurred_at' => 'datetime',
        ];
    }

    public function intern(): BelongsTo
    {
        return $this->belongsTo(Intern::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}