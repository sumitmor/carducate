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
            'course_ids.*' => 'exists:courses,id', // Überprüfen, ob die IDs existieren
        ]);

        $grouping = Grouping::find($groupingId);

        if (!$grouping) {
            return response()->json(['message' => 'Grouping not found'], 404);
        }

        // Kurse zuweisen (existierende Verknüpfungen werden nicht dupliziert)
        $grouping->courses()->syncWithoutDetaching($validated['course_ids']);

        // Log zur besseren Nachverfolgbarkeit
        \Log::info('Courses assigned to grouping', [
            'grouping_id' => $groupingId,
            'course_ids' => $validated['course_ids']
        ]);

        return response()->json(['message' => 'Courses assigned successfully'], 200);
    }

    public function removeCourse($groupingId, $courseId)
    {
        $grouping = Grouping::find($groupingId);

        if (!$grouping) {
            return response()->json(['message' => 'Grouping not found'], 404);
        }

        $grouping->courses()->detach($courseId); // Kurs entfernen

        return response()->json(['message' => 'Course removed from group successfully'], 200);
    }

}
