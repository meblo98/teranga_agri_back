<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\ContactRequest;
use App\Models\Land;
use Illuminate\Support\Facades\Auth;

class ContactRequestController extends Controller
{
    /**
     * Store a newly created contact request in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'land_id' => 'required|exists:lands,id',
            'message' => 'required|string|max:1000',
        ]);

        // Prevent user from contacting themselves
        $land = Land::findOrFail($validated['land_id']);
        if ($land->user_id === Auth::id()) {
            return response()->json(['message' => 'You cannot contact yourself.'], 400);
        }

        // Check if request already exists (optional, but good for spam prevention)
        $existing = ContactRequest::where('land_id', $validated['land_id'])
            ->where('sender_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if ($existing) {
            return response()->json(['message' => 'You already have a pending request for this land.'], 400);
        }

        $contactRequest = ContactRequest::create([
            'land_id' => $validated['land_id'],
            'sender_id' => Auth::id(),
            'message' => $validated['message'],
            'status' => 'pending'
        ]);

        return response()->json($contactRequest, 201);
    }

    /**
     * Display a listing of the resource for the land owner.
     */
    public function indexOwner()
    {
        // Get all lands owned by the user
        $landIds = Land::where('user_id', Auth::id())->pluck('id');

        // Get requests for these lands
        $requests = ContactRequest::with(['sender', 'land'])
            ->whereIn('land_id', $landIds)
            ->latest()
            ->get();

        return response()->json($requests);
    }
}
