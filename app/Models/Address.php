<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\StudentModel;

class Address extends Model
{
    //
    protected $guard = [];
    protected $table = '_address';
    public function student()
    {
        return $this->belongsTo(StudentModel::class,'Student_id');
    }
}
