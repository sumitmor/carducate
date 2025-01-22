<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grouping;

class GroupingCoursesController extends Controller
{
    /**
     * Alle Kurse einer Gruppe abrufen.
     */
    public function getCourses($groupingId)
    {
        $grouping = Grouping::with('courses')->find($groupingId);

        if (!$grouping) {
            return response()->json(['message' => 'Grouping not found'], 404);
        }

        return response()->json($grouping->courses, 200);
    }

    /**
     * Kurse einer Gruppe zuweisen.
     */
    public function assignCourses(Request $request, $groupingId)
    {
        $validated = $request->validate([
            'course_ids' => 'required|array',
            'course_ids.*' => 'exists:courses,id',
        ]);

        $grouping = Grouping::findOrFail($groupingId);

        // Kurse zuweisen (existierende Verknüpfungen werden nicht dupliziert)
        $grouping->courses()->syncWithoutDetaching($validated['course_ids']);

        // Mitglieder der Gruppe laden
        $members = $grouping->users;

        // Beziehungen zwischen Mitgliedern und Kursen erstellen
        foreach ($validated['course_ids'] as $courseId) {
            foreach ($members as $member) {
                $member->courses()->syncWithoutDetaching([$courseId]);
            }
        }

        return response()->json(['message' => 'Courses assigned successfully'], 200);
    }

    public function removeCourse($groupingId, $courseId)
    {
        $grouping = Grouping::findOrFail($groupingId);

        // Kurs aus der Gruppe entfernen
        $grouping->courses()->detach($courseId);

        // Mitglieder der Gruppe laden
        $members = $grouping->users;

        // Beziehungen zwischen Mitgliedern und dem Kurs entfernen
        foreach ($members as $member) {
            $member->courses()->detach($courseId);
        }

        return response()->json(['message' => 'Course removed from group successfully'], 200);
    }

}
