<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Für Auth
use App\Models\Course;
use App\Models\Userinfo;

class CourseCardsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $course_id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $course = $currentUser->courses()->withPivot('userinfo_id')->get()->find($course_id);

        if ($course != null) {
            return $course->cards()->get();
        }
        return response()->json(['message' => 'forbidden: course not found for this user'], 200);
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
