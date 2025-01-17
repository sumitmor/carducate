<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Grouping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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
        Log::info('Request Data:', $request->all());

        $validated = $request->validate([
            'grouping_name' => 'required|string|max:255',
            'password' => 'required|string|max:255',
            'members' => 'nullable|array', // Optional: Mitglieder hinzufügen
            'members.*' => 'exists:users,id',
            'courses' => 'nullable|array', // Optional: Kurse hinzufügen
            'courses.*' => 'exists:courses,id',
        ]);

        $creatorId = Auth::id();

        Log::info('Creating group:', [
            'grouping_name' => $validated['grouping_name'],
            'password' => $validated['password'],
            'creator_id' => $creatorId,
            'members' => $validated['members'] ?? [],
            'courses' => $validated['courses'] ?? [],
        ]);

        // Gruppe erstellen
        $grouping = Grouping::create([
            'grouping_name' => $validated['grouping_name'],
            'password' => $validated['password'],
            'creator_id' => $creatorId,
        ]);

        // Mitglieder hinzufügen
        if (!empty($validated['members'])) {
            $grouping->users()->attach($validated['members']);
        }

        // Kurse hinzufügen
        if (!empty($validated['courses'])) {
            $grouping->courses()->attach($validated['courses']);
        }

        // **Aktualisierung der Tabelle `course_userinfo`**
        if (!empty($validated['members']) && !empty($validated['courses'])) {
            foreach ($validated['courses'] as $courseId) {
                foreach ($validated['members'] as $memberId) {
                    \DB::table('course_userinfo')->updateOrInsert(
                        ['course_id' => $courseId, 'userinfo_id' => $memberId],
                        ['created_at' => now(), 'updated_at' => now()]
                    );
                }
            }
        }

        return response()->json([
            'message' => 'Group created successfully!',
            'grouping' => $grouping->load('users', 'courses'),
        ], 201);
    }

    public function addMember(Request $request, $groupingId)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:users,id',
        ]);

        $grouping = Grouping::find($groupingId);
        if (!$grouping) {
            return response()->json(['message' => 'Grouping not found'], 404);
        }

        // Benutzer der Gruppe hinzufügen
        $grouping->users()->attach($validated['member_id']);

        // Kurse der Gruppe dem Benutzer zuordnen
        $courseIds = \DB::table('course_grouping')
            ->where('grouping_id', $groupingId)
            ->pluck('course_id');

        foreach ($courseIds as $courseId) {
            \DB::table('course_userinfo')->updateOrInsert(
                ['course_id' => $courseId, 'userinfo_id' => $validated['member_id']],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        return response()->json(['message' => 'Member added successfully and courses assigned'], 200);
    }

    public function removeMember($groupingId, $memberId)
    {
        $grouping = Grouping::find($groupingId);

        if (!$grouping) {
            return response()->json(['message' => 'Grouping not found'], 404);
        }

        // Benutzer aus der Gruppe entfernen
        $grouping->users()->detach($memberId);

        // Option 1: Zuordnung zu Kursen der Gruppe entfernen
        $courseIds = \DB::table('course_grouping')
            ->where('grouping_id', $groupingId)
            ->pluck('course_id');

        \DB::table('course_userinfo')
            ->where('userinfo_id', $memberId)
            ->whereIn('course_id', $courseIds)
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
