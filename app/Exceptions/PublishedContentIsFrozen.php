<?php

namespace App\Exceptions;

use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class PublishedContentIsFrozen extends RuntimeException
{
    public static function for(Model $model): self
    {
        return new self(sprintf(
            'Published content cannot change (%s %s). Make a new curriculum version instead.',
            class_basename($model),
            $model->getKey() ?? '(new)',
        ));
    }
}
