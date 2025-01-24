<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grouping;

class GroupingUsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $grouping_id)
    {
        $grouping = Grouping::find($grouping_id);
        return $grouping->users()->get();
    }
}
