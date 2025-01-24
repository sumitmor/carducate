<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stack;

class StackCardsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $stack_id)
    {
        $stack = Stack::find($stack_id);
        return $stack->cards()->get();
    }
}
