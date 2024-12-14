<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Grouping extends Model
{
    use HasFactory;

    protected $fillable = [
        'grouping_name',
        'password'
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(Userinfo::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Userinfo::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class);
    }
}
