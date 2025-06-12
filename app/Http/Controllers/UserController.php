<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //
    public function Register(Request $request)
    {

        $existing= User::where('name',$request->name)->first();
        if(!$existing)
        {
            User::create([
                'name' => $request->name,
                'email'=> $request->email,
                //hash the password
                'password' => bcrypt($request->password)
            ]);
            return response()->json([
                'message' => 'User registered successfully'
            ], 201);
        }

        return response()->json([
            'message' => 'User already exist'
        ], 409);
    }
    public function Login(Request $request)
    {
           $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Login successful',
                'token' => $token
            ], 200);
        }
        return response()->json([
            'message' => 'Invalid credentials'
        ], 401);
    }
    public function view()
    {
        return response()->json([
             "message" => "you are authenticated"
        ], 200);
    }
}
