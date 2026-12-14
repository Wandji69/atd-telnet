<?php

namespace App\Models;

use Database\Factories\FraudFlagFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FraudFlag extends Model
{
    /** @use HasFactory<FraudFlagFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['score' => 'float'];
    }
}