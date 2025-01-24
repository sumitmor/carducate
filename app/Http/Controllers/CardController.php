<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

// Für Auth
use App\Models\Card;
use App\Models\Stack;
use App\Models\Userinfo;
use App\Models\Learnprogress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cards = Card::all();
        return $cards;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $stack = Stack::find($request['stack_id']);

        if ($stack != null) {
            $course = $stack->course()->first();

            if ($course->creator_id != $currentUser->id) {
                return response()->json([
                    'message' => "Can't create card, no stack with id {$request['stack_id']} found for this user"
                ], 200);
            }

            $validated = $request->validate([
                'question' => 'required|string|max:255',
                'answer' => 'required|string|max:1024',
                'stack_id' => 'required|numeric',
                'img' => 'nullable|file|image|max:2048'
            ]);

            $card = Card::firstOrCreate([
                'question' => $validated['question'],
                'answer' => $validated['answer'],
                'stack_id' => $validated['stack_id'],
            ]);

            if ($request->hasFile('img')) {
                $file = $request->file('img');

                // Store the file (e.g., in the "public/avatars" directory)
                $filePath = $file->store("imgs", "public");

                // Save file path or URL to the database
                $card->img = Storage::url($filePath);
                $card->save();
            }

            $progress = Learnprogress::firstOrCreate([
                'userinfo_id' => $currentUser->id,
                'card_id' => $card->id
            ]);

            return response()->json([
                'message' => $card->wasRecentlyCreated ? 'Card created successfully!' : 'Card already exists!',
                'card' => $card
            ], 201);
        }

        return response()->json([
            'message' => "Can't create card, no stack with id {$request['stack_id']} found for this user"
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $card = Card::find($id);
        return $card;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $resource = Card::find($id);

        if ($resource && ($resource->course()->first()->creator()->first() == $currentUser)) {
            $validated = $request->validate([
                'question' => 'required|string|max:255',
                'answer' => 'required|string|max:1024',
                'img' => 'nullable|file|image|max:2048',
                'delOld' => 'required|boolean'
            ]);

            $progress = Learnprogress::firstOrCreate([
                'userinfo_id' => $currentUser->id,
                'card_id' => $resource->id
            ]);

            $resource->update([
                'question' => $validated['question'],
                'answer' => $validated['answer']
            ]);

            if ($request->hasFile('img')) {
                if ($resource->img) {
                    $oldFilePath = str_replace('storage/', '', $resource->getRawOriginal('img'));
                    Storage::disk('public')->delete($oldFilePath);
                }
                $file = $request->file('img');

                // Store the file (e.g., in the "public/avatars" directory)
                $filePath = $file->store("imgs", "public");

                // Save file path or URL to the database
                $resource->img = Storage::url($filePath);
                $resource->save();
            }

            if ($request['delOld']) {
                if ($resource->img) {
                    $oldFilePath = str_replace('storage/', '', $resource->getRawOriginal('img'));
                    \Log::info('Relativer Pfad vor dem Löschen: ' . $oldFilePath);

                    Storage::disk('public')->delete($oldFilePath);
                    $resource->img = null;
                    $resource->save();
                }
            }
            return response()->json(['message' => 'Card updated successfully', 'card' => $resource], 200);
        }

        return response()->json(['message' => 'Card not found'], 404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $currentUser = Userinfo::find(Auth::user()->id);
        $resource = Card::find($id);

        if ($resource && ($resource->course()->first()->creator()->first() == $currentUser)) {
            if ($resource->img) {
                $oldFilePath = str_replace('storage/', '', $resource->img);
                Storage::disk('public')->delete($oldFilePath);
            }
            $resource->delete();
            return response()->json(['message' => 'Card deleted successfully'], 200);
        }

        return response()->json(['message' => 'Card not found'], 404);
    }
}
