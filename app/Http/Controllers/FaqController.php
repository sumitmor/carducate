<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Holt Elemente einer Klasse aus der Datenbank
        $faqs = Faq::all();
        // Erzeuge die entsprechende Antwort und sende sie zurück
        return $faqs;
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
        // Holt Elemente einer Klasse aus der Datenbank
        $faq = Faq::find($id);
        // Erzeuge die entsprechende Antwort und sende sie zurück
        return $faq;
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
