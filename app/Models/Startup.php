<?php

namespace App\Models;

use Database\Factories\StartupFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'slug',
    'founder_name',
    'study_program_id',
    'description',
    'long_description',
    'stage',
    'sector',
    'batch',
    'logo',
    'email',
    'phone',
    'is_published',
    'featured',
])]
class Startup extends Model
{
    /** @use HasFactory<StartupFactory> */
    use HasFactory;

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'featured' => 'boolean',
        ];
    }
}
