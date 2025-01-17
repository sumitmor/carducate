<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'conversation_id',
        'status',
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
