<?php

namespace App\Http\Controllers;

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

    public function showUsers(string $id)
    {
        $ticket = Ticket::find($id);
        $users = array();
        array_push($users, UserInfo::find($ticket->receiver_id));
        array_push($users, UserInfo::find($ticket->sender_id));
        return json_encode($users, JSON_PRETTY_PRINT);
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
