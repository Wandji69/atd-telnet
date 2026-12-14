<?php

namespace App\Models;

class Device extends Model
{
    protected function casts(): array
    {
        return ['last_synced_at' => 'datetime'];
    }
}