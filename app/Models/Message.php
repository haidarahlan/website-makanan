<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['user_id', 'subject', 'body'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
