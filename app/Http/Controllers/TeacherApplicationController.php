<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Grouping;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth; // Für Auth
use App\Models\User;
use App\Models\Userinfo;
use App\Models\TeacherApplication;
use Illuminate\Http\Request;

class TeacherApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $aps = TeacherApplication::where('status', 'in review')->get();

        $aps = $aps->map(function($s) {
            $s->user = User::find($s->applicant_id);
            return $s;
        });

        return $aps;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $ap = TeacherApplication::where('applicant_id', $currentUser->id)->first();

        if ($ap) {
            return response()->json([
                'message' => 'Application ' . $ap->status . '. updated@' . $ap->updated_at . ($ap->status == 'accepted' ? '. Logout and Login to see the changes' : '.')
            ], 200);
        }

        $validated = $request->validate([
            'msg' => 'required|string|max:1024',
        ]);

        if (!$request->has('msg')) {
            return response()->json(['error' => 'msg is missing in the request'], 400);
        }

        $apCreate = TeacherApplication::firstOrCreate([
            'applicant_id' => $currentUser->id,
            'msg' => $validated['msg'] ?? null,
            'status' => 'in review'
        ]);

        return response()->json([
            'message' => 'Application to become a teacher successfully sent!',
            'application' => $apCreate
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $ticket = TeacherApplication::find($id);
        return $ticket;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $userRoles = $currentUser->roles()->get()->toArray();
        $isAdmin = in_array("Admin", array_column(array_map(fn($obj) => (array)$obj, $userRoles), 'name'));

        if (!$isAdmin) return response()->json(['message' => 'Unauthorized'], 401);

        $resource = TeacherApplication::where('applicant_id', $id)->first();
        if ($resource) {
            $validated = $request->validate([
                'isAccepted' => 'required|boolean',
            ]);

            $applicant = Userinfo::find($id);

            if ($validated['isAccepted']) {
                $applicant->roles()->syncWithoutDetaching(2);
                $resource->status = 'accepted';
                $resource->update();

                DB::table('role_userinfo')
                    ->where('userinfo_id', $applicant->id)
                    ->where('role_id', 2)
                    ->update(['created_at' => now(), 'updated_at' => now()]);

                return response()->json([
                    'message' => 'Accepted application / Added teacher role to user.',
                    'userinfo' => $applicant,
                    'roles' => $applicant->roles()->get()
                ], 200);
            } else {
                $applicant->roles()->detach(2);
                $resource->status = 'declined';
                $resource->update();

                //check if user has groupings, if so, assign admin as new creator of group
                Grouping::where('creator_id', $applicant->id)->update([
                    'creator_id' => 1,
                    'password' => 'creatorDeletedAccount!',       // so no new members can join in "dead" grouping
                    'updated_at' => now()
                ]);
                //same for courses
                Course::where('creator_id', $applicant->id)->update([
                    'creator_id' => 1,
                    'visible' => 0,                              // hide course
                    'updated_at' => now()
                ]);

                return response()->json([
                    'message' => 'Declined application / Removed teacher role from user.',
                    'userinfo' => $applicant,
                    'roles' => $applicant->roles()->get()
                ], 200);
            }

        }

        return response()->json(['message' => 'Teacher application not found'], 404);
    }
}
