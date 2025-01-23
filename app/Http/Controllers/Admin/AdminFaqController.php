<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Auth; // Für Auth
use App\Models\Userinfo;
use App\Models\Faq;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminFaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::all();
        return $faqs;
    }

    public function store(Request $request)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $userRoles = $currentUser->roles()->get()->toArray();
        $isAdmin = in_array("Admin", array_column(array_map(fn($obj) => (array)$obj, $userRoles), 'name'));

        if (!$isAdmin) return response()->json(['message' => 'Unauthorized'], 401);

        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:255'
        ]);

        $faq = Faq::firstOrCreate([
            'question' => $validated['question'],
            'answer' => $validated['answer'],
        ]);
        
        return response()->json([
            'message' => $faq->wasRecentlyCreated ? 'Faq created successfully!' : 'Faq already exists!',
            'faq' => $faq
        ], 201);
    }
    
    public function show(string $id)
    {
        $faq = Faq::find($id);
        return $faq;
    }
    
    public function update(Request $request, string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $userRoles = $currentUser->roles()->get()->toArray();
        $isAdmin = in_array("Admin", array_column(array_map(fn($obj) => (array)$obj, $userRoles), 'name'));

        if (!$isAdmin) return response()->json(['message' => 'Unauthorized'], 401);

        $resource = Faq::find($id);
        if ($resource) {
            $validated = $request->validate([
                'question' => 'required|string|max:255',
                'answer' => 'required|string|max:255',
            ]);

            $resource->update($validated);
            return response()->json(['message' => 'Faq updated successfully'], 200);
        }

        return response()->json(['message' => 'Faq not found'], 404);
    }
    
    public function destroy(string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $userRoles = $currentUser->roles()->get()->toArray();
        $isAdmin = in_array("Admin", array_column(array_map(fn($obj) => (array)$obj, $userRoles), 'name'));

        if (!$isAdmin) return response()->json(['message' => 'Unauthorized'], 401);

        $resource = Faq::find($id);
        if ($resource) {
            $resource->delete();
            return response()->json(['message' => 'Faq deleted successfully'], 200);
        }

        return response()->json(['message' => 'Faq not found'], 404);
    }
}
