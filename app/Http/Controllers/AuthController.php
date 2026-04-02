<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string']
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Invalidate credentials'], 401);
        }
        
        $token = Auth::user()->createToken("api-token")->plainTextToken;
     
        return response()->json(['message' => 'Authenticated.', 'token' => $token]);
    }
}
