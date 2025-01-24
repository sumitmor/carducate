<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Card;

class CardCourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $card_id)
    {
        $card = Card::find($card_id);
        return $card->course()->get();
    }
}
