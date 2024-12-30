<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth; // Für Auth
use App\Models\Course;
use App\Models\Userinfo;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        return $currentUser->courses()->withPivot('userinfo_id')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $currentUser = Userinfo::find(Auth::user()->id);

        $validated = $request->validate([
            'course_name' => 'required|string|max:255',
            'visible' => 'required|boolean'
        ]);

        $course = Course::firstOrCreate([
            'course_name' => $validated['course_name'],
            'visible' => $validated['visible'],
            'creator_id' => $currentUser->id
        ]);

        $currentUser->courses()->syncWithoutDetaching($course);
        
        return response()->json([
            'message' => $course->wasRecentlyCreated ? 'Course created successfully!' : 'Course already exists!',
            'course' => $course
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        return $currentUser->courses()->withPivot('userinfo_id')->get()->find($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $resource = $currentUser->courses()->withPivot('userinfo_id')->get()->find($id);

        if ($resource && ($resource->creator()->first() == $currentUser)) {
            $validated = $request->validate([
                'course_name' => 'required|string|max:255',
            ]);

            $resource->update($validated);
            return response()->json(['message' => 'Course updated successfully'], 200);
        }

        return response()->json(['message' => 'Course not found'], 404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $resource = Course::find($id);

        if ($resource && ($resource->creator()->first() == $currentUser)) {
            $resource->delete();
            return response()->json(['message' => 'Course deleted successfully'], 200);
        }

        return response()->json(['message' => 'Course not found'], 404);
    }
}
