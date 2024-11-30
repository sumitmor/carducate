<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    public function stacks(): HasMany
    {
        return $this->hasMany(Stack::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(Userinfo::class);
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class);
    }
}
