<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Message extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     * In columns mein hum data save kar sakte hain.
     */
    protected $fillable = [
        'user_id',
        'user_message',
        'ai_response',
    ];

    /**
     * Relationship: Message belongs to a User.
     * Ye batata hai ke har message ka ek malik (User) hai.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}