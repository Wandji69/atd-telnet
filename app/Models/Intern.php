<?php

namespace App\Models;

use Database\Factories\InternFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'reference_photo_key'])]
#[Hidden(['pin_hash'])]
class Intern extends Model
{
    /** @use HasFactory<InternFactory> */
    use HasFactory, SoftDeletes;

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function cards(): HasMany
    {
        return $this->hasMany(Card::class);
    }
}