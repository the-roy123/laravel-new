<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Address;
use App\Models\StudentModel;

class AddressController extends Controller
{
    //
    public function view()
    {
        $student=StudentModel::find(2);
        $address=Address::whereBelongsTo($student,'student')->get();
        return response()->json($address);

    }
} 
