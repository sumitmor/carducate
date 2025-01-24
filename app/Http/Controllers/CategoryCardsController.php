<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryCardsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $category_id)
    {
        $category = Category::find($category_id);
        return $category->cards()->withPivot('category_id')->get();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $category_id, string $card_id)
    {
        $category = Category::find($category_id);
        return $category->cards()->withPivot('category_id')->find($card_id);
    }
}
