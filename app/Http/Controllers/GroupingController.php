<?php

namespace App\Http\Controllers;

use App\Models\Grouping;
use Illuminate\Http\Request;

class GroupingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groupings = Grouping::all();
        return $groupings;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        {
            $validated = $request->validate([
                'grouping_name' => 'required|string|max:255',
                'password' => 'required|string|max:255'
            ]);
    
            $grouping = Grouping::firstOrCreate([
                'grouping_name' => $validated['grouping_name'],
                'password' => $validated['password'],
            ]);
            
            return response()->json([
                'message' => $grouping->wasRecentlyCreated ? 'Grouping created successfully!' : 'Grouping already exists!',
                'grouping' => $grouping
            ], 201);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $grouping = Grouping::find($id);
        return $grouping;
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
