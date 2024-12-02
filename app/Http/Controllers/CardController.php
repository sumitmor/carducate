<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Stack;
use App\Models\Course;
use Illuminate\Http\Request;

class CardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cards = Card::all();
        return $cards;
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
        $card = Card::find($id);
        return $card;
    }

    public function showStack(string $id)
    {
        $card = Card::find($id);
        $stack = Stack::find($card->stack_id);
        return $stack;
    }

    public function showCourse(string $id) {
        $card = Card::find($id);
        $stack = Stack::find($card->stack_id);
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
