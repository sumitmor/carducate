<?php

namespace App\Http\Controllers;

use App\Models\Learnprogress;
use App\Models\User;
use App\Models\Userinfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $userinfo = Userinfo::find($id);
        return $userinfo;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return "hi";
        $user = Auth::user(); // Authenticated Use
        $userinfo = Userinfo::getUserinfo($user); // Related Userinfo model


        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'
        ]);

        // Update the user's information
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        return response()->json([
            'message' => 'Saved Userinfo',
            'progress' => $user
        ], 201);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function updateSelf(Request $request)
    {
        return auth('sanctum')->user();

    }
}
