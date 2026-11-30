<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use InvalidArgumentException;

trait HasClientUuid
{
    use HasUuids;

    public static function bootHasClientUuid(): void
    {
        static::creating(function (Model $model): void {
            $id = $model->getKey();

            if ($id !== null && ! Str::isUuid((string) $id)) {
                throw new InvalidArgumentException('The primary key must be a canonical UUID.');
            }
        });
    }
}