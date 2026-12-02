<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class company extends Model
{
    protected $fillable = [

        'name',
        'email',
        'address',
        'phone',
        "logo",
        "website",
        "description",
        "user_id"
    ];

    function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

  
}
