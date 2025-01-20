<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Grouping extends Model
{
    use HasFactory;

    protected $fillable = ['grouping_name', 'password', 'creator_id'];
    protected $hidden = ['password'];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(Userinfo::class, 'grouping_userinfo', 'grouping_id', 'userinfo_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_grouping', 'grouping_id', 'course_id');
    }
}
