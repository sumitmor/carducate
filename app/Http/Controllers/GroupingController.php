<?php

namespace App\Http\Controllers;

use App\Models\Grouping;
use App\Models\Course;
use App\Models\Userinfo;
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $grouping = Grouping::find($id);
        return $grouping;
    }

    public function showCourses(string $id)
    {
        $grouping = Grouping::find($id);
        return $grouping->courses()->withPivot('grouping_id')->get();
    }

    public function showUsers(string $id)
    {
        $grouping = Grouping::find($id);
        return $grouping->userinfos()->withPivot('grouping_id')->get();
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
