<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth; // Für Auth
use App\Models\Card;
use App\Models\Stack;
use App\Models\Course;
use App\Models\Userinfo;
use App\Models\Learnprogress;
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
        $currentUser = Userinfo::find(Auth::user()->id);
        $stack = Stack::find($request['stack_id']);
        
        if ($stack != null) {
            $course = $stack->course()->first();

            if ($course->creator_id != $currentUser->id) {
                return response()->json([
                    'message' => "Can't create card, no stack with id {$request['stack_id']} found for this user"
                ], 200);
            }
            
            $validated = $request->validate([
                'question' => 'required|string|max:255',
                'answer' => 'required|string|max:1024',
                'stack_id' => 'required|numeric',
            ]);

            $card = Card::firstOrCreate([
                'question' => $validated['question'],
                'answer' => $validated['answer'],
                'stack_id' => $validated['stack_id'],
            ]);

            $progress = Learnprogress::firstOrCreate([
                'userinfo_id' => $currentUser->id,
                'card_id' => $card->id
            ]);
            
            return response()->json([
                'message' => $card->wasRecentlyCreated ? 'Card created successfully!' : 'Card already exists!',
                'card' => $card
            ], 201);
        }
        
        return response()->json([
            'message' => "Can't create card, no stack with id {$request['stack_id']} found for this user"
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $card = Card::find($id);
        return $card;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $resource = Card::find($id);

        if ($resource && ($resource->course()->first()->creator()->first() == $currentUser)) {
            $validated = $request->validate([
                'question' => 'required|string|max:255',
                'answer' => 'required|string|max:1024',
            ]);

            $progress = Learnprogress::firstOrCreate([
                'userinfo_id' => $currentUser->id,
                'card_id' => $resource->id
            ]);

            $resource->update($validated);
            return response()->json(['message' => 'Card updated successfully'], 200);
        }

        return response()->json(['message' => 'Card not found'], 404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $resource = Card::find($id);

        if ($resource && ($resource->course()->first()->creator()->first() == $currentUser)) {
            $resource->delete();
            return response()->json(['message' => 'Card deleted successfully'], 200);
        }

        return response()->json(['message' => 'Card not found'], 404);
    }
}
