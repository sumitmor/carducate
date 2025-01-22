<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Für Auth
use Illuminate\Support\Facades\Hash; // Für Hash::make
use Illuminate\Support\Facades\Validator; // Für Validator::make
use App\Models\User;
use App\Models\Userinfo;
use App\Models\Role;
use Laravel\Sanctum\PersonalAccessToken;

use App\Mail\RegistrationMail;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }
        $validated = $validator->validated();
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        // eintrag des neuen users in der userinfos erstellen
        $roleBenutzer = Role::find(3);
        $userinfo = Userinfo::create([
            'id' => $user->id
        ]);
        Userinfo::find($user->id)->roles()->syncWithoutDetaching($roleBenutzer);

        // registration email versenden
        Mail::to($user->email)->send(new RegistrationMail($user->name));

        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
            'roles' => UserInfo::getUserinfo($user)->roles()->pluck('name'),
        ]);
    }

    public function login(Request $request)
    {
        if (!Auth::attempt($request->only('email','password'))) {
            return response()->json(['message' => 'Invalid login'], 401);
        }
        $user = User::where('email', $request['email'])->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
            'roles' => UserInfo::getUserinfo($user)->roles()->pluck('name'),
        ]);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        $user->tokens()->delete();
        return response()->json(['message' => 'Logged out'], 200);
    }

    public function validatetoken(Request $request) {
        $token = $request->bearerToken();

        $accessToken = PersonalAccessToken::findToken($token);

        if (!$accessToken || !$accessToken->tokenable) {
            return response()->json(['error' => 'Invalid token'], 401);
        }

        $returnArray = [
            'access_token'=>$request->bearerToken(),
            'token_type'=>'Bearer',
            'user'=>$accessToken->tokenable,
            'roles'=>Userinfo::find($accessToken->tokenable->id)->roles()->pluck('name'),
        ];
        return response()->json($returnArray, 200);
    }
}
