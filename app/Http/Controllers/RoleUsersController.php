<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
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
}
