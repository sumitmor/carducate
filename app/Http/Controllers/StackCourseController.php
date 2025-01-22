<?php

namespace App\Http\Controllers;

use App\Models\Userinfo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Stack;
use Illuminate\Support\Facades\Auth;

class StackCourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $stack_id)
    {
        $stack = Stack::find($stack_id);
        return $stack->course()->get();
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
        //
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

    public function pendingCards(string $stack_id)
    {
        $currentUser = Userinfo::find(Auth::id());

        if (!$currentUser) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // Fetch the stack
        $stack = $currentUser->stacks()->where('stacks.id', $stack_id)->first();

        if (!$stack) {
            return response()->json(['message' => 'Forbidden: course not found for this user'], 403);
        }

        // Retrieve all cards from the stack
        $cards = $stack->cards()
            ->with('learnprogresses') // Eager load learnprogress to avoid N+1 queries
            ->get()
            ->filter(function ($card) use ($currentUser) {
                // Include if there is no learnprogress
                if ($card->learnprogresses->isEmpty()) {
                    return true;
                }

                // Include if there is a learnprogress meeting the criteria
                foreach ($card->learnprogresses as $progress) {
                    if ($progress->userinfo_id === $currentUser->id) {
                        switch ($progress->repetitions) {
                            case 1:
                                if ($progress->updated_at->lte(Carbon::now()->subDays(1))) {
                                    return true;
                                }
                                return false;
                            case 2:
                                if ($progress->updated_at->lte(Carbon::now()->subDays(3))) {
                                    return true;
                                }
                                return false;
                            case 3:
                                if ($progress->updated_at->lte(Carbon::now()->subDays(7))) {
                                    return true;
                                }
                                return false;
                            case 4:
                                if ($progress->updated_at->lte(Carbon::now()->subDays(15))) {
                                    return true;
                                }
                                return false;
                            case 5:
                                return false;
                            default:
                                return true;
                        }

                    }
                }

                return false;
            });

        return $cards->values(); // Reset keys in the collection
    }
}
