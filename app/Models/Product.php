<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['startup_id', 'name', 'slug', 'description', 'price', 'unit', 'image'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    public function startup(): BelongsTo
    {
        return $this->belongsTo(Startup::class);
    }

    protected function casts(): array
    {
        return [
            'price' => 'integer',
        ];
    }
}
