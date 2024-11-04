<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Template extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'file'];

    public function getRouteKeyName(): string
    {
        return 'file';
    }
    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }
}
