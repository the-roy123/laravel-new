<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class debug_log extends Controller
{
    //
    public function index()
    {
        Log::info('hello world');
    }
}
