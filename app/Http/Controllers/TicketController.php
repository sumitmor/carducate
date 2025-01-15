<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth; // Für Auth
use App\Models\Ticket;
use App\Models\Userinfo;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tickets = Ticket::all();
        return $tickets;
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
        $ticket = Ticket::find($id);
        return $ticket;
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

    public function contactAdmin(Request $request) {
        $currentUser = Userinfo::find(Auth::user()->id);

        $validated = $request->validate([
            'msg' => 'required|string|max:1024',
        ]);

        $ticket = Ticket::firstOrCreate([
            'msg' => $validated['msg'],
            'receiver_id' => 1,
            'sender_id' => $currentUser->id
        ]);

        return response()->json([
            'message' => 'Successfully sent message to admin.',
            'ticket' => $ticket
        ], 201);
    }

    public function adminTickets(Request $request) {
        $currentUser = Userinfo::find(Auth::user()->id);
        $userRoles = $currentUser->roles()->get()->toArray();
        $isAdmin = in_array("Admin", array_column(array_map(fn($obj) => (array)$obj, $userRoles), 'name'));

        if (!$isAdmin) return response()->json(['message' => 'Unauthorized'], 401);

        $tickets = Ticket::where('sender_id', 1)->orWhere('receiver_id', 1)->get();

        return response()->json($tickets, 201);
    }
}
