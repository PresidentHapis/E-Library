<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'user_id', // Foreign key to link member to user
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
