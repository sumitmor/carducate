<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth; // Für Auth
use App\Models\Course;
use App\Models\Userinfo;
use Illuminate\Http\Request;

class CoursePublicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $coursesPublic = Course::where('visible', '1')
            ->with('userRating')
            ->with('ratings')
            ->withAvg('ratings', 'rating')
            ->get();

        return $coursesPublic;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // used for connecting a user with a public course
        $currentUser = Userinfo::find(Auth::user()->id);

        $validated = $request->validate([
            'course_id' => 'required|numeric',
            'join' => 'required|boolean'
        ]);

        $course = Course::find($validated['course_id']);

        if (sizeof($course->toArray()) == 0) return response()->json(['message' => 'Course not found'], 404);

        if ($validated['join']) {
            if ($currentUser->courses->contains($course)) return response()->json(['message' => "User is already a member ob this course."], 201);

            $currentUser->courses()->syncWithoutDetaching($course);
            return response()->json(['message' => "Successfully joined course #$course->id \"$course->course_name\""], 201);
        } else {
            if ($course->creator_id == $currentUser->id) return response()->json(['message' => "Course created by this user, can't leave."], 201);

            $currentUser->courses()->detach($course);
            return response()->json(['message' => "Left course #$course->id \"$course->course_name\""], 201);
        }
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


    // custom functions
    public function joined() {
        $currentUser = Userinfo::find(Auth::user()->id);
        return response()->json($currentUser->courses()->where('creator_id', '!=', $currentUser->id)->with('userRating')->with('ratings')->withAvg('ratings', 'rating')->get(), 200);
    }
}
