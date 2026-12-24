<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['key', 'title'])]
class Program extends Model
{
    public function versions(): HasMany
    {
        return $this->hasMany(CurriculumVersion::class);
    }
}
