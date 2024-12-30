<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth; // Für Auth
use App\Models\Stack;
use App\Models\Course;
use App\Models\Userinfo;
use Illuminate\Http\Request;

class StackController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stacks = Stack::all();
        return $stacks;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $courseExists = Course::find($request['course_id']);

        if ($courseExists == null || $courseExists->creator_id != $currentUser->id) {
            return response()->json([
                'message' => "Can't create stack, no course with id {$request['course_id']} found for this user"
            ], 200);
        }

        $validated = $request->validate([
            'stack_name' => 'required|string|max:255',
            'course_id' => 'required|numeric',
        ]);

        $stack = Stack::firstOrCreate([
            'stack_name' => $validated['stack_name'],
            'course_id' => $validated['course_id'],
        ]);
        
        return response()->json([
            'message' => $stack->wasRecentlyCreated ? 'Stack created successfully!' : 'Stack already exists!',
            'stack' => $stack
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $stack = Stack::find($id);
        return $stack;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $resource = Stack::find($id);

        if ($resource && ($resource->course()->first()->creator()->first() == $currentUser)) {
            $validated = $request->validate([
                'stack_name' => 'required|string|max:255',
            ]);

            $resource->update($validated);
            return response()->json(['message' => 'Stack updated successfully'], 200);
        }

        return response()->json(['message' => 'Stack not found'], 404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $resource = Stack::find($id);

        if ($resource && ($resource->course()->first()->creator()->first() == $currentUser)) {
            $resource->delete();
            return response()->json(['message' => 'Stack deleted successfully'], 200);
        }

        return response()->json(['message' => 'Stack not found'], 404);
    }
}
