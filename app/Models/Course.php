<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\hasManyThrough;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_name',
        'visible',
        'creator_id'
    ];

    public function stacks(): HasMany
    {
        return $this->hasMany(Stack::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(Userinfo::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Userinfo::class);
    }

    public function groupings()
    {
        return $this->belongsToMany(Grouping::class, 'course_grouping', 'course_id', 'grouping_id');
    }

    public function cards(): HasManyThrough
    {
        return $this->hasManyThrough(Card::class, Stack::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    public function userRating(): HasOne
    {
        return $this->hasOne(Rating::class)->where('userinfo_id', auth()->id());
    }
}
