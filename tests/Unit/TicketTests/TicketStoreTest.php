<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Userinfo;
use App\Http\Controllers\TicketController;

use Illuminate\Foundation\Testing\DatabaseTransactions;

class TicketStoreTest extends TestCase
{
    use DatabaseTransactions;

    public function testStoreTicket()
    {
        // test sender
        $user = User::factory()->create();
        Userinfo::create(['id' => $user->id]);
        $token = $user->createToken('TestToken')->plainTextToken;
        
        $this->actingAs($user, 'sanctum');

        $receiver = User::factory()->create();
        Userinfo::create(['id' => $receiver->id]);

        $existingTicket = Ticket::factory()->create([
            'sender_id' => $user->id,
            'receiver_id' => $receiver->id,
            'conversation_id' => 999999,
            'status' => 'open',
        ]);
        
        $request = Request::create('/api/tickets', 'POST', [
            'msg' => 'Test message',
            'receiver_id' => $receiver->id,
            'conversation_id' => $existingTicket->conversation_id,
        ], [], [], [
            'HTTP_AUTHORIZATION' => "Bearer $token",
        ]);
        
        $controller = new TicketController();
        $result = $controller->store($request);
        
        $this->assertDatabaseHas('tickets', [
            'msg' => 'Test message',
            'sender_id' => $user->id,
            'receiver_id' => $receiver->id,
            'conversation_id' => $existingTicket->conversation_id,
            'status' => 'sent',
        ]);
        
        $this->assertDatabaseHas('tickets', [
            'sender_id' => $user->id,
            'conversation_id' => $existingTicket->conversation_id,
            'status' => 'seen',
        ]);
        
        $this->assertEquals('Test message', $result->msg);
        $this->assertEquals($user->id, $result->sender->id);
        $this->assertEquals($receiver->id, $result->receiver->id);
    }
}
