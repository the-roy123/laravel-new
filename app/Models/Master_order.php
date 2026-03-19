<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Master_order extends Model
{
    //
    protected $table='master_order';
    protected $fillable=['cid','adid','amount','status','created','updated','rid','bid','valid','remark','latitude','longitude'];
    public $timestamps = false;
}
