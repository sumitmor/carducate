<?php

namespace App\Http\Controllers;

use App\Models\Grouping;
use Illuminate\Http\Request;

class GroupingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groupings = Grouping::with('creator:id,email')->get();

        return response()->json($groupings, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'grouping_name' => 'required|string|max:255',
            'password' => 'required|string|max:255',
        ]);

        $grouping = Grouping::create([
            'grouping_name' => $validated['grouping_name'],
            'password' => $validated['password'],
            'creator_id' => $request->user()->id, // Ersteller aus der Authentifizierung
        ]);

        return response()->json([
            'message' => 'Grouping created successfully!',
            'grouping' => $grouping
        ], 201);
    }

    public function addMember(Request $request, $groupingId)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:userinfos,id', // Überprüfen, ob die member_id in userinfos existiert
        ]);

        $grouping = Grouping::find($groupingId);
        if (!$grouping) {
            return response()->json(['message' => 'Grouping not found'], 404);
        }

        // Mitglied hinzufügen
        $grouping->users()->attach($validated['member_id']);

        return response()->json(['message' => 'Member added successfully'], 200);
    }

    public function removeMember($groupingId, $memberId)
    {
        $grouping = Grouping::find($groupingId);

        if (!$grouping) {
            return response()->json(['message' => 'Grouping not found'], 404);
        }

        $isMember = \DB::table('grouping_userinfo')
            ->where('grouping_id', $groupingId)
            ->where('userinfo_id', $memberId)
            ->exists();

        if (!$isMember) {
            return response()->json(['message' => 'Member not found in group'], 404);
        }

        \DB::table('grouping_userinfo')
            ->where('grouping_id', $groupingId)
            ->where('userinfo_id', $memberId)
            ->delete();

        return response()->json(['message' => 'Member removed successfully'], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $grouping = Grouping::find($id);

        if (!$grouping) {
            return response()->json(['message' => 'Grouping not found'], 404);
        }

        // Hole alle Mitglieder-IDs aus grouping_userinfo
        $memberUserinfoIds = $grouping->users()->pluck('userinfo_id');

        // Hole die zugehörigen Benutzer-IDs aus der userinfos-Tabelle
        $memberUserIds = \DB::table('userinfos')
            ->whereIn('id', $memberUserinfoIds)
            ->pluck('id');

        // Hole die Mitgliederinformationen aus der users-Tabelle
        $members = \DB::table('users')
            ->whereIn('id', $memberUserIds)
            ->select('id', 'name', 'email', 'created_at', 'updated_at')
            ->get();

        return response()->json([
            'id' => $grouping->id,
            'grouping_name' => $grouping->grouping_name,
            'password' => $grouping->password,
            'creator_id' => $grouping->creator_id,
            'members' => $members, // Zurückgegebene Mitglieder
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'grouping_name' => 'sometimes|string|max:255',
            'password' => 'sometimes|string|max:255',
        ]);

        $grouping = Grouping::find($id);

        if (!$grouping) {
            return response()->json(['message' => 'Grouping not found.'], 404);
        }

        $grouping->update($validated);

        return response()->json([
            'message' => 'Grouping updated successfully!',
            'grouping' => $grouping
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $grouping = Grouping::find($id);

        if (!$grouping) {
            return response()->json(['message' => 'Grouping not found.'], 404);
        }

        $grouping->delete();

        return response()->json(['message' => 'Grouping deleted successfully!'], 200);
    }
}
