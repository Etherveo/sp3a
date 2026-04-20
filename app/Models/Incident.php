<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'uid');
    }

    public function alsintan()
    {
        return $this->belongsTo(Alsintan::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}