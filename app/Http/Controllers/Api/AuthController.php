<?php


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Validator;

class AuthController extends Controller
{
    // Register user (API version)
    public function register(Request $request)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:user,admin', // Ensure role is either user or admin
        ]);

        // Check if validation failed
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);  // HTTP 422 Unprocessable Entity
        }

        // Create new user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        // Log the user in
        Auth::login($user);

        // Return response with user data and token (optional)
        return response()->json([
            'status' => 'success',
            'message' => 'User registered and logged in successfully.',
            'user' => $user
        ], 201);  // HTTP 201 Created
    }

    // Login user (API version)
   public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        $token = $user->createToken('authToken')->plainTextToken;

        return response()->json(['token' => $token]);
    }

    return response()->json(['error' => 'Invalid credentials'], 401);
}

    // Logout user (API version)
    public function logout(Request $request)
    {
        // Log out the user
        Auth::logout();

        return response()->json([
            'status' => 'success',
            'message' => 'Logged out successfully.',
        ], 200);  // HTTP 200 OK
    }
    
    
      public function getProfile()
    {
        $user = Auth::user();
        
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                // Add other fields you want to expose
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at
            ]
        ]);
    }
    
}
