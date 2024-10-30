<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Element extends Model
{
    use HasFactory;

    protected static function boot(): void
    {
        parent::boot();

        static::deleting(function($element) {
            $element->contents()->delete();
        });
    }

    protected $fillable = ['name', 'type', 'page_id'];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function contents(): HasMany
    {
        return $this->hasMany(Content::class);
    }
}
