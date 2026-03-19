<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Roles extends Model
{
    //
    public $timestamps=false;
    public function user2()
    {
        return $this->belongsToMany(User2::class,'user_roles');
    }
}
