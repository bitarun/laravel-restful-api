<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * @group Authentication
 *
 * APIs for managing authentication
 */
class AuthController extends Controller
{
    /**
     * Register
     *
     * This API registers a new user.
     *
     * @bodyParam password_confirmation string required The confirmation of the password
     */
    public function register(UserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('RegisterToken')->plainTextToken;

        return response()->json([
            'message' => 'You have been successfully registered.',
            'token' => $token,
        ], 201);
    }

    /**
     * Login
     *
     * This API authenticates a user and returns a token.
     */
    public function login(LoginRequest $request)
    {
        if (!Auth::attempt(request(['email', 'password']))) {
            return response()->json([
                'error' => 'Your login was not successfully!',
            ], 401);
        }

        $user = User::where('email', $request->email)->first();

        // If you want to delete old user's tokens (in this way, every user has just one token) (↓)
        // $user->tokens()->delete();

        $token = $user->createToken('LoginToken')->plainTextToken;

        return response()->json([
            'message' => 'You have been successfully logged in.',
            'user' => new UserResource($user),
            'token' => $token,
        ], 200);
    }

    /**
     * Logout
     *
     * This API revokes the authenticated user's token.
     *
     * @authenticated
     */
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json([
            'message' => 'You have been successfully logged out.',
        ], 200);
    }
}
