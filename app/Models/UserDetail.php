<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    protected $fillable = [
        'user_id', 'full_name', 'avatar', 'phone', 'gender', 'birthdate', 'address'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
