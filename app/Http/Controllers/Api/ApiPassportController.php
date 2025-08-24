<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ApiPassportController extends Controller
{
    // Register API [name, email, profile_image, password, password_confirmation]

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|string|email|max:255|unique:users',
            'password'          => 'required|string|min:6|confirmed',
            'profile_image'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        // Check Image Available
        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('uploads', 'custom');
            $data['profile_image'] = $path;
        }

        $user = User::create([
            'name'          => $data['name'],
            'email'         => $data['email'],
            'password'      => bcrypt($data['password']),
            'profile_image' => $data['profile_image'] ?? null,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'User Registered successfully!'
        ]);
    }

    // Login API [email, password]

    public function login(Request $request)
    {
        $request->validate([
            'email'     => 'required|string|email',
            'password'  => 'required|string',
        ]);


        $user = User::where('email', $request->email)->first();
        if (!empty($user)) {
            if (Hash::check($request->password, $user->password)) {
                $token = $user->createToken('myToken')->accessToken;

                return response()->json([
                    'status' => true,
                    'message' => 'Login successful',
                    'token'   => $token,
                ], 200);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => "Password didn't match",
                ]);
            }
        } else {
            return response()->json([
                'status' => false,
                'message' => "Email not Found",
            ]);
        }
    }


    // Profile Api
    public function profile()
    {
        $userData = Auth::user();

        return response()->json([
            'status' => true,
            'message' => 'profile data',
            'data' => $userData
        ]);
    }

    // Refresh Token APi

    public function refreshToken()
    {

        auth()->user()->token()->revoke();
        $user = auth()->user();
        $token = $user->createToken('myToken')->accessToken;

        return response()->json([
            'status' => true,
            'message' => 'Token re-issued',
            'token' => $token
        ]);
    }

    // Logout Api
    public function Logout()
    {
        auth()->user()->token()->revoke();

        return response()->json([
            'status' => true,
            'message' => 'User logged out',
        ]);
    }
}
