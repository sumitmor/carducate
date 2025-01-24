<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth; // Für Auth
use App\Models\Course;
use App\Models\Userinfo;
use Illuminate\Http\Request;

use App\Http\Controllers\LearnprogressController;

class CourseStacksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $course_id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $course = Course::find($course_id);
        $stacks = $course->stacks()->get();

        $lpc = new LearnprogressController();

        $withProgress = $stacks->map(function($s) use ($lpc, $currentUser) {
            $s->progress = $lpc->stackProgressInternal($s->id, $currentUser);
            return $s;
        });

        return $withProgress;

        return $stacks;
    }
}
