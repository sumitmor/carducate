<?php

namespace App\Http\Controllers;

use http\Client\Curl\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Grouping;
use Illuminate\Http\Request;
use App\Models\Userinfo;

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
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'User not authenticated'], 401);
        }

        $validated = $request->validate([
            'grouping_name' => 'required|string|max:255',
            'password' => 'required|string|max:255',
            'members' => 'nullable|array',
            'members.*' => 'exists:userinfos,id',
            'courses' => 'nullable|array',
            'courses.*' => 'exists:courses,id',
        ]);

        // Verhindere, dass der Creator als Member hinzugefügt wird
        if (!empty($validated['members']) && in_array($user->id, $validated['members'])) {
            return response()->json(['message' => 'The creator cannot be added as a member.'], 400);
        }

        $grouping = Grouping::create([
            'grouping_name' => $validated['grouping_name'],
            'password' => $validated['password'],
            'creator_id' => $user->id,
        ]);

        if (!empty($validated['members'])) {
            $grouping->users()->attach($validated['members']);
        }

        if (!empty($validated['courses'])) {
            $grouping->courses()->attach($validated['courses']);

            // Füge die Kurse auch den Mitgliedern der Gruppe hinzu
            foreach ($validated['members'] ?? [] as $memberId) {
                $userinfo = Userinfo::findOrFail($memberId);
                foreach ($validated['courses'] as $courseId) {
                    $userinfo->courses()->syncWithoutDetaching([$courseId]);
                }
            }
        }

        return response()->json([
            'message' => 'Group created successfully!',
            'grouping' => $grouping->load('users', 'courses'),
        ], 201);
    }
    public function userGroups()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'User not authenticated'], 401);
        }

        // Hole die Userinfo des Benutzers
        $userinfo = Userinfo::find($user->id);

        if (!$userinfo) {
            return response()->json(['message' => 'No userinfo found for this user'], 404);
        }

        // Hole die Gruppen, in denen der Benutzer Mitglied ist
        $groups = $userinfo->groupings()
            ->with([
                'creator:id,email', // Lade den Ersteller der Gruppe
                'courses:id,course_name', // Lade die Kurse der Gruppe
            ])
            ->get();

        return response()->json($groups, 200);
    }

    public function addMember(Request $request, $groupingId)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:userinfos,id', // Validierung bleibt gleich
        ]);

        // Finde die Gruppe
        $grouping = Grouping::findOrFail($groupingId);

        // Überprüfe, ob das Mitglied bereits in der Gruppe ist
        if ($grouping->users()->where('id', $validated['member_id'])->exists()) {
            return response()->json(['message' => 'User is already a member of this group'], 400);
        }

        // Verhindere, dass der Creator als Member hinzugefügt wird
        if ($validated['member_id'] === $grouping->creator_id) {
            return response()->json(['message' => 'The creator cannot be added as a member.'], 400);
        }

        // Benutzer zur Gruppe hinzufügen
        $grouping->users()->attach($validated['member_id']);

        // Hole alle Kurse der Gruppe
        $courses = $grouping->courses;

        // Füge die Kurse dem Benutzer hinzu
        $userinfo = Userinfo::findOrFail($validated['member_id']);
        foreach ($courses as $course) {
            $userinfo->courses()->syncWithoutDetaching([$course->id]);
        }

        return response()->json(['message' => 'Member added successfully and courses assigned'], 200);
    }

    public function removeMember($groupingId, $memberId)
    {
        // Finde die Gruppe
        $grouping = Grouping::findOrFail($groupingId);

        if (!$grouping->users()->where('id', $memberId)->exists()) {
            return response()->json(['message' => 'User is not a member of this group'], 404);
        }

        // Entferne den Benutzer aus der Gruppe
        $grouping->users()->detach($memberId);

        // Hole die Kurse der Gruppe
        $courses = $grouping->courses;

        // Überprüfe jeden Kurs, ob der Benutzer in einer anderen Gruppe mit diesem Kurs ist
        $userinfo = Userinfo::findOrFail($memberId);

        foreach ($courses as $course) {
            // Prüfe, ob der Benutzer noch in einer anderen Gruppe ist, die denselben Kurs hat
            $isInAnotherGroupWithCourse = Grouping::whereHas('users', function ($query) use ($memberId) {
                $query->where('userinfo_id', $memberId);
            })
                ->whereHas('courses', function ($query) use ($course) {
                    $query->where('id', $course->id);
                })
                ->exists();

            // Wenn der Benutzer nicht in einer anderen Gruppe mit diesem Kurs ist, entferne die Beziehung
            if (!$isInAnotherGroupWithCourse) {
                $userinfo->courses()->detach($course->id);
            }
        }

        return response()->json(['message' => 'Member removed successfully and course assignments updated'], 200);
    }

    public function search(Request $request)
    {
        $query = $request->get('query');

        if (!$query) {
            return response()->json(['message' => 'Query parameter is required'], 400);
        }

        // Hole alle Gruppen, die dem Suchbegriff entsprechen
        $groups = Grouping::where('grouping_name', 'LIKE', "%$query%")
            ->with(['creator:id,email', 'users:id', 'courses:id,course_name']) // Lade Creator-Daten, Mitglieder und Kurse
            ->get();

        return response()->json($groups);
    }

    public function join(Request $request, $groupingId)
    {
        $grouping = Grouping::findOrFail($groupingId);

        // Überprüfen, ob das Passwort korrekt ist
        if ($grouping->password !== $request->password) {
            return response()->json(['message' => 'Invalid password'], 403);
        }

        // Hole die Member-ID, entweder aus der Anfrage oder aus dem authentifizierten Benutzer
        $memberId = $request->input('member_id') ?? Auth::id();

        if (!$memberId) {
            return response()->json(['message' => 'User not authenticated'], 403);
        }

        // Überprüfen, ob der Benutzer der Creator der Gruppe ist
        if ($grouping->creator_id === $memberId) {
            return response()->json(['message' => 'You cannot join a group that you created'], 400);
        }

        // Überprüfen, ob der Benutzer bereits Mitglied ist
        if ($grouping->users()->where('id', $memberId)->exists()) {
            return response()->json(['message' => 'You are already a member of this group'], 400);
        }

        // Füge den Benutzer der Gruppe hinzu
        $grouping->users()->attach($memberId);

        // Füge alle Kurse der Gruppe dem Benutzer hinzu
        $userinfo = Userinfo::findOrFail($memberId);
        foreach ($grouping->courses as $course) {
            $userinfo->courses()->syncWithoutDetaching([$course->id]);
        }

        return response()->json(['message' => 'Successfully joined the group!'], 200);
    }

    public function show($id)
    {
        $grouping = Grouping::with(['users.user', 'courses'])->findOrFail($id);

        // Verknüpfe die User-Daten (name, email) direkt mit den Users der Gruppe
        $grouping->users->map(function ($userinfo) {
            $user = $userinfo->user; // Hole die Beziehung zum User
            $userinfo->name = $user->name ?? null; // Füge den Namen hinzu
            $userinfo->email = $user->email ?? null; // Füge die E-Mail hinzu
            return $userinfo;
        });

        return response()->json($grouping, 200);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'grouping_name' => 'sometimes|string|max:255',
            'password' => 'sometimes|string|max:255',
        ]);

        $grouping = Grouping::findOrFail($id);

        $grouping->update($validated);

        return response()->json([
            'message' => 'Grouping updated successfully!',
            'grouping' => $grouping,
        ], 200);
    }

    public function destroy(string $id)
    {
        $grouping = Grouping::findOrFail($id);
        $grouping->delete();

        return response()->json(['message' => 'Grouping deleted successfully!'], 200);
    }
}
