<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Für Auth
use App\Models\Userinfo;
use App\Models\Learnprogress;

class LearnprogressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        return $currentUser->learnprogresses()->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $currentUser = Userinfo::find(Auth::user()->id);

        $validated = $request->validate([
            'card_id' => 'required|numeric'
        ]);

        $progress = Learnprogress::firstOrCreate([
            'userinfo_id' => $currentUser->id,
            'card_id' => $validated['card_id']
        ]);

        return response()->json([
            'message' => 'Saved Learnprogress',
            'progress' => $progress
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        return $currentUser->learnprogresses()->get()->where('card_id', $id)->first();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);

        $validated = $request->validate([
            'answerCorrect' => 'required|boolean'
        ]);

        $progress = Learnprogress::firstOrCreate(['userinfo_id'=>$currentUser->id, 'card_id'=>$id]);
        
        $progress->repetitions = $validated['answerCorrect'] ? $progress->repetitions + 1 : 0;
        if ($progress->repetitions > 5) $progress->repetitions = 5;

        $progress->save();

        return response()->json([
            'message' => $progress->wasRecentlyCreated ? 'Learnprogress created successfully!' : 'Learnprogress updated successfully!',
            'learnprogress' => $progress
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
