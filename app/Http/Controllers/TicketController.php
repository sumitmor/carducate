<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth; // Für Auth
use App\Models\Ticket;
use App\Models\User;
use App\Models\Userinfo;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $tickets = $currentUser->tickets()->get();

        $ticketsExtended = $tickets->map(function($ticket) {
            $ticket->sender = User::find($ticket->sender_id);
            $ticket->receiver = User::find($ticket->receiver_id);

            unset($ticket->sender_id, $ticket->receiver_id);
            return $ticket;
        });

        return $ticketsExtended;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $currentUser = Userinfo::find(Auth::user()->id);

        $validated = $request->validate([
            'msg' => 'required|string|max:1024',
            'receiver_id' => 'required|numeric',
            'conversation_id' => 'numeric',
        ]);

        $convId = isset($validated['conversation_id']) ? $validated['conversation_id'] : Ticket::max('conversation_id')+1;

        Ticket::where('sender_id', $currentUser->id)->where('conversation_id', $convId)->where('status', 'open')->update(['status' => 'seen']);
    
        $ticket = Ticket::firstOrCreate([
            'msg' => $validated['msg'],
            'sender_id' => $currentUser->id,
            'receiver_id' => $validated['receiver_id'],
            'conversation_id' => $convId,
            'status' => 'sent',
        ]);
        
        $ticket->sender = User::find($ticket->sender_id);
        $ticket->receiver = User::find($ticket->receiver_id);
        unset($ticket->sender_id, $ticket->receiver_id);

        return $ticket;
            
        return response()->json([
            'message' => $roles->wasRecentlyCreated ? 'Role created successfully!' : 'Role already exists!',
            'grouping' => $roles
        ], 201);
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

        $newConversationId = Ticket::max('conversation_id')+1;

        $ticket = Ticket::firstOrCreate([
            'receiver_id' => 1,
            'sender_id' => $currentUser->id,
            'msg' => $validated['msg'],
        ],[
            'conversation_id' => $newConversationId,
            'status' => 'sent',
        ]);

        $ticket->sender = User::find($ticket->sender_id);
        $ticket->receiver = User::find($ticket->receiver_id);
        unset($ticket->sender_id, $ticket->receiver_id);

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

        $ticketsExtended = $tickets->map(function($ticket) {
            $ticket->sender = User::find($ticket->sender_id);
            $ticket->receiver = User::find($ticket->receiver_id);

            unset($ticket->sender_id, $ticket->receiver_id);
            return $ticket;
        });

        return response()->json($tickets, 201);
    }
}
