<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

// Für Auth
use App\Models\Course;
use App\Models\Userinfo;

class CourseCardsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $course_id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $course = $currentUser->courses()->withPivot('userinfo_id')->get()->find($course_id);

        if ($course != null) {
            return $course->cards()->get();
        }
        return response()->json(['message' => 'forbidden: course not found for this user'], 200);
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

    public function pendingCards(string $course_id)
    {
        $currentUser = Userinfo::find(Auth::id());

        if (!$currentUser) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // Fetch the course
        $course = $currentUser->courses()->withPivot('userinfo_id')->where('id', $course_id)->first();

        if (!$course) {
            return response()->json(['message' => 'Forbidden: course not found for this user'], 403);
        }

        // Retrieve all cards from the course
        $cards = $course->cards()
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
