<?php

namespace App\Http\Controllers;

use App\Models\Stack;
use App\Models\Card;
use App\Models\Course;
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $stack = Stack::find($id);
        return $stack;
    }

    public function showCards(string $id) {
        $stack = Stack::find($id);
        $cards = Card::where('stack_id', $stack->id)->get();
        return $cards;
    }

    public function showCourse(string $id) {
        $stack = Stack::find($id);
        $course = Course::find($stack->course_id);
        return $course;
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
