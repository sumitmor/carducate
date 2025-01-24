<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Userinfo extends Model
{
    use HasFactory;

    protected $fillable = ['id','avatar'];

    // Custom accessor to return the absolute URL for 'avatar'
    public function getAvatarAttribute($value)
    {
        if ($value) {
            return url($value);
        }
        return null;
    }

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

    public function stacks() {
        return Stack::query()
            ->join('courses', 'stacks.course_id', '=', 'courses.id')
            ->join('course_userinfo', 'courses.id', '=', 'course_userinfo.course_id')
            ->where('course_userinfo.userinfo_id', $this->id)
            ->select('stacks.*');
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class);
    }

    public function createdCourses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function tickets()
    {
        return Ticket::query()
            ->select('tickets.*')
            ->where('sender_id', $this->id)
            ->orWhere('receiver_id', $this->id)
            ->orderBy('updated_at', 'desc');
    }

    public static function getUserinfo($user): ?Userinfo
    {
        return Userinfo::where('id', $user->id)->first();
    }

    public function learnprogresses(): HasMany
    {
        return $this->hasMany(Learnprogress::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }
}
