<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request)  
    {
        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => "Username yoki password xato"], 401);
        } 
 
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([    
            'token' => $token,          
            'user' => [      
                'id' => $user->id,      
                'username' => $user->username,
                'role' => $user->role,
            ],
        ]);
    }   

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => "Logout muvaffaqiyatli bajarildi"]);
    }
}