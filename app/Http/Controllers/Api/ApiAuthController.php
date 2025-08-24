<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ApiAuthController extends Controller
{
    // Sanctum Api
    // Register Api - name, email, password, password_confirmation
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed',
        ]);

        User::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'User registered successfully'
        ]);
    }


    // Login Api

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        // user email check
        $user = User::where('email', $request->email)->first();

        if (!empty($user)) {

            // password check
            if (Hash::check($request->password, $user->password)) {

                $token = $user->createToken("myToken")->plainTextToken;
                return response()->json([
                    'status' => true,
                    'message' => 'Logged in successfully',
                    'token' => $token
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => "password didn't match",
                ]);
            }
        } else {
            return response()->json([
                'status' => false,
                'message' => "email is Invalid",
            ], 401);
        }
    }


    // Profile Api
    public function profile()
    {
        $userdata = auth()->user();

        return response()->json([
            'status' => true,
            'message' => 'Profile data',
            'data' => $userdata
        ]);
    }

    // logout Api

    public function logout()
    {
        auth()->user()->tokens()->delete();

        return response()->json([
            'status' => true,
            'message' => 'User logged out'
        ]);
    }
}
