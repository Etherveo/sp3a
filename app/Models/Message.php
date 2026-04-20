<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'messages';
    protected $primaryKey = 'mid';

    protected $fillable = [
        'chat_id',
        'sender_id',
        'message',
        'is_read',
        'is_delete',
        'reply_to_mid',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_delete' => 'boolean',
    ];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class, 'chat_id', 'chat_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id', 'uid');
    }

    public function replyTo()
    {
        return $this->belongsTo(self::class, 'reply_to_mid', 'mid');
    }

    public function replies()
    {
        return $this->hasMany(self::class, 'reply_to_mid', 'mid');
    }
}