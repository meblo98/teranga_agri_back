<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\TechnicianProfile;
use App\Models\User;

class TechnicianController extends Controller
{
    public function index(Request $request)
    {
        $query = TechnicianProfile::with('user')->where('is_available', true);

        if ($request->has('specialty')) {
            $query->where('specialty', 'like', '%' . $request->specialty . '%');
        }

        return response()->json($query->latest()->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'specialty' => 'required|string',
            'experience_years' => 'required|integer',
            'cv_path' => 'nullable|string',
        ]);

        $profile = $request->user()->technicianProfile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $request->only(['specialty', 'experience_years', 'cv_path', 'is_available'])
        );

        return response()->json($profile, 201);
    }

    public function show(TechnicianProfile $technicianProfile)
    {
        return response()->json($technicianProfile->load('user'));
    }

    public function update(Request $request, TechnicianProfile $technicianProfile)
    {
        if ($technicianProfile->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $technicianProfile->update($request->all());

        return response()->json($technicianProfile);
    }

    public function destroy(Request $request, TechnicianProfile $technicianProfile)
    {
        if ($technicianProfile->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $technicianProfile->delete();
        return response()->json(null, 204);
    }
}
