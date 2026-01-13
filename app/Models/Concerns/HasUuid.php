<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUuid
{
    /**
     * Boot the HasUuid trait for a model.
     */
    protected static function bootHasUuid(): void
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    /**
     * Initialize the HasUuid trait for an instance.
     */
    public function initializeHasUuid(): void
    {
        // Ensure the primary key is set as non-incrementing UUID
        $this->keyType = 'string';
        $this->incrementing = false;
    }
}
