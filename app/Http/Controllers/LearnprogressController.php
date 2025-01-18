<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Für Auth
use App\Models\Userinfo;
use App\Models\Course;
use App\Models\Stack;
use App\Models\Card;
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


    // custom functions to receive progress for various collections

    public function cardProgress($cardId = null) {
        $currentUser = Userinfo::find(Auth::user()->id);
        $sumProgress = 0;

        // check progress for one card if id was set in url
        if ($cardId) {
            return response()->json([
                'card' => $cardId,
                'progress' => $this->calcCardProgress($cardId)
            ], 200);
        }

        //check for all cards
        $courses = $currentUser->courses()->get();
        if (sizeof($courses) == 0) return response()->json(['message' => 'No cards found'], 200);
        foreach ($courses as &$course) {
            $courseCards = $course->cards()->get();
            $sumProgress += $this->calcCardsProgress($courseCards);
        }

        return response()->json([
            'progress' => $sumProgress/sizeof($courses)
        ], 200);
    }

    public function stackProgress($stackId = null) {
        $currentUser = Userinfo::find(Auth::user()->id);
        $sumProgress = 0;

        // check progress for one stack if id was set in url
        if ($stackId) {
            $stack = Stack::find($stackId);
            $stackCards = $stack->cards()->get();
            if (sizeof($stackCards) == 0) return response()->json(['message' => 'No cards found'], 200);

            return response()->json([
                'stack' => $stackId,
                'progress' => $this->calcCardsProgress($stackCards)
            ], 200);
        }

        // check for all stacks
        $stacks = $currentUser->stacks()->get();
        foreach ($stacks as &$stack) {
            $stackCards = $stack->cards()->get();
            $sumProgress += $this->calcCardsProgress($stackCards);
        }
        return response()->json([
            'progress' => (sizeof($stacks) == 0 ? 0 : $sumProgress/sizeof($stacks))
        ], 200);

        return $stacks;
    }

    public function courseProgress($courseId = null, $currentUser = null) {
        if (!$currentUser) $currentUser = Userinfo::find(Auth::user()->id);
        $sumProgress = 0;

        // check progress for one course if id was set in url
        if ($courseId) {
            $course = Course::find($courseId);
            $courseCards = $course->cards()->get();
            if (sizeof($courseCards) == 0) return response()->json(['message' => 'No cards found'], 200);

            return response()->json([
                'course' => $courseId,
                'progress' => $this->calcCardsProgress($courseCards)
            ], 200);
        }

        // check for all courses
        $courses = $currentUser->courses()->get();
        foreach ($courses as &$course) {
            $courseCards = $course->cards()->get();
            $sumProgress += $this->calcCardsProgress($courseCards);
        }
        return response()->json([
            'progress' => (sizeof($courses) == 0 ? 0 : $sumProgress/sizeof($courses))
        ], 200);
    }


    public function stackProgressInternal($stackId) {
        $sumProgress = 0;
        
        $stack = Stack::find($stackId);
        if (!$stack) return 0;
        $stackCards = $stack->cards()->get();
        if (sizeof($stackCards) == 0) return 0;
        
        return round($this->calcCardsProgress($stackCards), 2);
    }
    
    public function courseProgressInternal($courseId) {
        $sumProgress = 0;
        
        $course = Course::find($courseId);
        if (!$course) return 0;
        $courseCards = $course->cards()->get();
        if (sizeof($courseCards) == 0) return 0;
        
        return round($this->calcCardsProgress($courseCards), 2);
    }

    private function calcCardsProgress($cardsArr) {
        $sumProgress = 0;
        foreach ($cardsArr as &$card) {
            $sumProgress += $this->calcCardProgress($card->id);
        }
        return (sizeof($cardsArr) == 0 ? 0 : $sumProgress/sizeof($cardsArr));
    }

    private function calcCardProgress($cardId) {
        $currentUser = Userinfo::find(Auth::user()->id);
        $progressExists = $currentUser->learnprogresses()->get()->where('card_id', $cardId)->first();
        if ($progressExists) {
            return ($progressExists->repetitions)/5;
        }
        return 0;
    }
}
