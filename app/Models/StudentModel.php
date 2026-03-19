<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Address; // Import the Address model

class StudentModel extends Model
{
    //
    protected $guard=[];
    protected $table = '_student';
    public function address()
    {
        return $this->hasMany(Address::class, 'Student_id', 'id');
    }
}
