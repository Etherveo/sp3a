<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $primaryKey = 'chat_id';
    protected $guarded = [];

    public function messages()
    {
        return $this->hasMany(Message::class, 'chat_id', 'chat_id');
    }

    public function latestMessage()
    {
        return $this->hasOne(Message::class, 'chat_id', 'chat_id')->ofMany('mid', 'max');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'uid');
    }
}