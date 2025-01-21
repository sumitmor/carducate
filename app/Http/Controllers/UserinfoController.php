<?php

namespace App\Http\Controllers;

use App\Models\Learnprogress;
use App\Models\User;
use App\Models\Userinfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Für Hash::make
use Illuminate\Support\Facades\Validator; // Für Validator::make

class UserinfoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth('sanctum')->user();
        $userinfo = UserInfo::getUserinfo($user);
        $userinfo->load(['roles']);
        return response()->json([
            'user' => $user,
            'userinfo' => $userinfo,
        ]);
    }

    public function searchUserinfos(Request $request)
    {
        $query = $request->get('query');

        $userinfos = \DB::table('userinfos')
            ->join('users', 'userinfos.id', '=', 'users.id')
            ->where('users.name', 'LIKE', "%{$query}%")
            ->orWhere('users.email', 'LIKE', "%{$query}%")
            ->select('userinfos.id as userinfo_id', 'users.id as user_id', 'users.name', 'users.email')
            ->get();

        return response()->json($userinfos, 200);
    }

    public function updateSelf(Request $request)
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'email' => 'string|email|max:255|unique:users,email,',
            'password' => 'string|min:8'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 422);
        }
        $validated = $validator->validated();

        // Update the user's information
        if ($request->has('name')) $user->name = $validated['name'];
        if ($request->has('email')) $user->email = $validated['email'];
        if ($request->has('password')) {
            $user->password = Hash::make($validated['password']);
            $user->tokens()->delete();
        }
        
        $user->save();

        return response()->json([
            'message' => 'Updated User',
            'user' => $user
        ], 201);
    }
}
