<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Stack;
use App\Models\Card;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::all();
        return $courses;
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
        $course = Course::find($id);
        return $course;
    }

    public function showStacks(string $id)
    {
        $course = Course::find($id);
        $stacks = Stack::where('course_id', $course->id)->get();
        return $stacks;
    }

    public function showCards(string $id)
    {
        $cards = array();
        $course = Course::find($id);
        $stacks = Stack::where('course_id', $course->id)->get();
        foreach ($stacks as $stack) {
            array_push($cards, Card::where('stack_id', $stack->id)->get());
        }
        return json_encode($cards, JSON_PRETTY_PRINT);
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
