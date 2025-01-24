<?php

namespace App\Http\Controllers;

use App\Models\Learnprogress;
use App\Models\User;
use App\Models\Userinfo;
use App\Models\Grouping;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Für Hash::make
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

// Für Validator::make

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

        if (is_null($request['name'])) unset($request['name']);
        if (is_null($request['email'])) unset($request['email']);
        if (is_null($request['password'])) unset($request['password']);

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

    public function uploadAvatar(Request $request)
    {
        $user = Auth::user();
        $userinfo = UserInfo::getUserinfo($user);

        // Validate the request
        $request->validate([
            'avatar' => 'required|file|image|max:2048', // Ensure it's an image file with a size limit
        ]);


        // Handle the file
        if ($request->hasFile('avatar')) {
            if ($userinfo->avatar) {
                $oldFilePath = str_replace('storage/', '', $userinfo->getRawOriginal('avatar'));
                Storage::disk('public')->delete($oldFilePath);
            }
            $file = $request->file('avatar');

            // Store the file (e.g., in the "public/avatars" directory)
            $filePath = $file->store("avatars", "public");

            // Save file path or URL to the database
            $userinfo->avatar = Storage::url($filePath);
            $userinfo->save();

            return response()->json(['message' => 'Avatar uploaded successfully', 'avatar_url' => $userinfo->avatar], 200);
        }

        return response()->json(['message' => 'No file uploaded'], 400);
    }

    public function deleteAccount() {
        $user = Auth::user();
        $userinfo = UserInfo::getUserinfo($user);

        //check if user has groupings, if so, assign admin as new creator of group
        Grouping::where('creator_id', $userinfo->id)->update([
            'creator_id' => 1,
            'password' => 'creatorDeletedAccount!',       // so no new members can join in "dead" grouping
            'updated_at' => now()
        ]);
        //same for courses
        Course::where('creator_id', $userinfo->id)->update([
            'creator_id' => 1,
            'visible' => 0,                              // hide course
            'updated_at' => now()
        ]);

        if ($userinfo->avatar) {
            $oldFilePath = str_replace('storage/', '', $userinfo->getRawOriginal('avatar'));
            Storage::disk('public')->delete($oldFilePath);
        }
        $user->delete();
        return response()->json(['message' => 'Account deleted'], 200);
    }
}
