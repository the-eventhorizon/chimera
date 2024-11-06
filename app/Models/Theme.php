<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Theme extends Model
{
    protected $guarded = [];

    public function templates(): HasMany
    {
        return $this->hasMany(Template::class);
    }

    public function isActive(): bool
    {
        return (bool) $this->active;
    }

    public static function getActiveTheme(): ?Theme
    {
        return self::where('active', 1)->first();
    }
}
