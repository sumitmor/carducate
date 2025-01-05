<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Userinfo extends Model
{
    use HasFactory;

    protected $fillable = ['id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function groupings(): BelongsToMany
    {
        return $this->belongsToMany(Grouping::class);
    }

    public function createdGroupings(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class);
    }

    public function createdCourses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public static function getUserinfo($user): ?Userinfo
    {
        return Userinfo::where('id', $user->id)->first();
    }

    public function learnprogresses(): HasMany
    {
        return $this->hasMany(Learnprogress::class);
    }
}
