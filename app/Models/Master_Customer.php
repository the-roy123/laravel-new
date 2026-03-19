<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Master_Customer extends Model
{
    //
    protected $table='master_customer';
    protected $guard=[];
    public $timestamps=false;
    protected $fillable=[
        'id',
        'ccode',
        'ltamount',
        'balance',
        'refby',
        'dnd_status',
        'dnd_reason',
        'customer_type',
        'name',
        'cno',
        'email',
    ];

}
