<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth; // Für Auth
use App\Models\Stack;
use App\Models\Card;
use App\Models\Learnprogress;
use App\Models\Course;
use App\Models\Userinfo;
use Illuminate\Http\Request;

use App\Http\Controllers\LearnprogressController;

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
            'stack_name' => 'required|string|max:50',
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
                'stack_name' => 'required|string|max:50',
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

    public function nRecentlyLearnedStacks(string $nStacks) {
        $currentUser = Userinfo::find(Auth::user()->id);
        $recentLearnings = Learnprogress::where('userinfo_id', $currentUser->id)->orderBy('updated_at', 'desc')->get();

        $lpc = new LearnprogressController();

        $recentLearnings = $recentLearnings->map(function($recent) use($lpc, $currentUser) {
            $stack = Card::with('stack.course')->find($recent->card_id)->stack;

            $recent->stack = $stack;
            $recent->stack->name = $stack->stack_name;

            $course = $stack->course;
            $recent->course = $course;
            $recent->course->name = $course->course_name;

            unset($recent->id, $recent->userinfo_id, $recent->card_id, $recent->repetitions, $recent->created_at);
            unset($recent->stack->created_at, $recent->stack->updated_at, $recent->stack->stack_name, $recent->stack->course_id);
            unset($recent->course->course_name, $recent->course->created_at, $recent->course->updated_at, $recent->course->visible, $recent->course->creator_id);

            return $recent;
        });


        $seen = [];
        $uniqueArray = [];
        foreach ($recentLearnings as $index => &$item) {
            $id = $item['stack']['id'];

            if (!isset($seen[$id])) {
                $seen[$id] = true;
                $uniqueArray[] = &$item;
            }
        }

        $sliced = collect($uniqueArray)->take($nStacks)->map(function($item) use($lpc, $currentUser) {
            $item['stack']['progress'] = $lpc->stackProgressInternal($item['stack']['id'], $currentUser);
            return $item;
        });

        return $sliced;
    }
}
 ?>