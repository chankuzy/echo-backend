<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponses;

    public function register(RegisterRequest $request): JsonResponse
    {
        $newUser = $request->validated($request->all());
        $user = User::create($newUser);

        event(new Registered($user));

        $user->sendEmailVerificationNotification();
        return $this->ok('Sign up success!!', [
            'token' => $user->createToken('auth_token')->plainTextToken
        ]);
    }

    public function login(LoginRequest $request)
    {
        $request->validated($request->all());

        if (!Auth::attempt($request->only('email', 'password'))) {
            return $this->error('Invalid credentials!', 401);
        }

        $user = User::firstWhere('email', $request->email);
        if ($user->hasVerifiedEmail()) {
            return $this->ok('Authenticated', [
                'token' => $user->createToken('auth_token')->plainTextToken
            ]);
        }
        $user->sendEmailVerificationNotification();
        return $this->ok('Authenticated', [
            'token' => $user->createToken('auth_token')->plainTextToken,
            'account_status' => 'Unverified'
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return $this->ok('Logged Out!');
    }

    public function profile(Request $request)
    {
        return response()->json($request->user());
    }
}
