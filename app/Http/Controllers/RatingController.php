<?php

namespace App\Http\Controllers;

use App\Models\Learnprogress;
use App\Models\Rating;
use App\Models\Userinfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        return $currentUser->rating()->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $currentUser = Userinfo::find(Auth::user()->id);

        $validated = $request->validate([
            'course_id' => 'required|numeric',
            'rating' => 'required|numeric'
        ]);

        $rating = Rating::firstOrCreate(['userinfo_id' => $currentUser->id, 'course_id' => $validated['course_id']]);

        $rating->rating = $validated['rating'];

        $rating->save();


        return response()->json([
            'message' => 'Saved Rating',
            'rating' => $rating
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        return $currentUser->rating()->get()->where('course_id', $id)->first();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);

        $validated = $request->validate([
            'rating' => 'required|numeric'
        ]);

        $rating = Rating::firstOrCreate(['userinfo_id' => $currentUser->id, 'course_id' => $id]);

        $rating->rating = $validated['rating'];

        $rating->save();

        return response()->json([
            'message' => $rating->wasRecentlyCreated ? 'Rating created successfully!' : 'Rating updated successfully!',
            'rating' => $rating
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
