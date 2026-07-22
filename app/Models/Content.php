<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Content extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'body', 'content', 'element_id'];

    public function element(): BelongsTo
    {
        return $this->belongsTo(Element::class);
    }
}
