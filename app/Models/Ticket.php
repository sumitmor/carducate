<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'msg'
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(Userinfo::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(Userinfo::class);
    }
}
