<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentModel; // Import the StudentModel

class StudentController extends Controller
{
    //
    public function index()
    {
        
      $students= StudentModel::where("Name","John Doe")->with('address')->get();


        // Return the students with their addresses
        return response()->json($students);
    }
}
