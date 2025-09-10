<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{

    protected $fillable = [
        'user_id',
        'phone_number',
        'address',
        'photo_path',
        'is_profile_complete',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
