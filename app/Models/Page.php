<?php

namespace App\Models;

use App\Models\Scopes\OrderScope;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

#[ScopedBy([
    OrderScope::class,
])]
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory;

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function($page) {
            if (!$page->exists || $page->isDirty('title')) {
                $page->slug = Str::slug($page->title);
            }
        });

        static::deleting(function($page) {
            foreach ($page->children as $child) {
                $child->delete();
            }
            foreach ($page->elements as $element) {
                $element->delete();
            }
        });
    }

    protected $fillable = ['title', 'slug', 'parent_id'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Page::class, 'parent_id');
    }

    public function elements(): HasMany
    {
        return $this->hasMany(Element::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function getAllParents(): Collection
    {
        $parents = collect();

        $parent = $this->parent;
        while ($parent) {
            $parents->push($parent);
            $parent = $parent->parent;
        }

        return $parents;
    }
}
