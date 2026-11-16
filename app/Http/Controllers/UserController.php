<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Mail\WelcomeMail;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        Mail::to($user->email)->send(new WelcomeMail($user));

        return response()->json([
            'message' => 'User Registered successfully',
            'user:' => $user], 200);

    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
        if (! Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'invalid email or password'], 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $token = $user->createToken('auth_Token')->plainTextToken;

        return response()->json([
            'message' => 'Login successfully',
            'user' => $user,
            'token' => $token], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout successfully'], 200);
    }

    public function getProfileUser(int $id)
    {
        $Profile = User::find($id)->profile;

        return response()->json($Profile, 200);
    }

    public function getUserTasks(int $id)
    {
        $tasks = User::find($id)->tasks;

        return response()->json($tasks, 200);
    }

    public function getUser()
    {
        $user_id = Auth::user()->id;
        $userData = User::with('profile')->findOrFail($user_id);

        return new UserResource($userData);
    }

    public function getAllUsers()
    {
        $users = User::with('profile')->get(); // أو paginate(10)

        return UserResource::collection($users);
    }
}
