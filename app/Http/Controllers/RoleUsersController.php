<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth; // Für Auth
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
use App\Models\Userinfo;
use App\Models\TeacherApplication;

class RoleUsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $role_id)
    {
        $role = Role::find($role_id);
        $users = $role->users()->get();

        $usersExtended = $users->map(function($user) use($role_id) {
            $user->user = User::find($user->id);
            if ($role_id == 2) $user->user->application = TeacherApplication::where('applicant_id', $user->id)->first();
            return $user->user;
        });

        return $usersExtended;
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function teachersOfGroupings() {
        $currentUser = Userinfo::find(Auth::user()->id);
        $groupings = $currentUser->groupings()->get();

        $groupings = $groupings->map(function($item) {
            $item->teacher = User::find($item->creator_id);

            unset($item->creator_id, $item->pivot, $item->created_at, $item->updated_at);
            unset($item->teacher->email_verified_at, $item->teacher->created_at, $item->teacher->updated_at);
            return $item;
        });

        return $groupings;
    }
}
