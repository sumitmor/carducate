<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth; // Für Auth
use App\Models\Course;
use App\Models\Userinfo;
use Illuminate\Http\Request;

use App\Http\Controllers\LearnprogressController;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $courses = $currentUser->courses()->withPivot('userinfo_id')->get();

        $lpc = new LearnprogressController();

        $withProgress = $courses->map(function($c) use ($lpc, $currentUser) {
            $c->progress = $lpc->courseProgressInternal($c->id, $currentUser);
            return $c;
        });

        return $courses;

        return response()->json([
            'courses' => $courses
        ], 201);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $currentUser = Userinfo::find(Auth::user()->id);

        $validated = $request->validate([
            'course_name' => 'required|string|max:50',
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

        $lpc = new LearnprogressController();

        $course = $currentUser->courses()->withPivot('userinfo_id')->get()->find($id);
        $course->progress = $lpc->courseProgressInternal($course->id, $currentUser);
        return $course;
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
                'course_name' => 'required|string|max:50',
                'visible' => 'boolean'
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
    public function resetProgress(string $id)
{
    $currentUser  = Userinfo::find(Auth::user()->id);
    
    // Retrieve the course with the pivot data
    $course = $currentUser ->courses()->with('stacks')->find($id);

    if (!$course) {
        return response()->json(['message' => 'Course not found'], 404);
    }

    try {
        
        $course->pivot->progress = 0; 
        $course->pivot->save(); 
       
        foreach ($course->stacks as $stack) {
            $stack->progress = 0; 
            $stack->save(); 
        }

        return response()->json(['message' => 'Progress reset successfully for course and stacks'], 200);
    } catch (\Exception $e) {
        
        return response()->json(['message' => 'An error occurred while resetting progress'], 500);
    }
}
}
