<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'answer',
        'stack_id',
        'img'
    ];

    // Custom accessor to return the absolute URL for 'img'
    public function getImgAttribute($value)
    {
        if ($value) {
            return url($value);
        }
        return null;
    }

    public function stack(): BelongsTo
    {
        return $this->belongsTo(Stack::class);
    }

    public function course(): BelongsTo
    {
        return $this->stack()->first()->course();
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function learnprogresses(): HasMany
    {
        return $this->hasMany(Learnprogress::class);
    }
}
