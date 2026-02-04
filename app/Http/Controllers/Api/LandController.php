<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Land;
use App\Models\SoilAnalysis;

class LandController extends Controller
{
    public function index(Request $request)
    {
        $query = Land::with(['owner', 'soilAnalysis']);

        if ($request->has('region')) {
            $query->where('region', $request->region);
        }

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        return response()->json($query->latest()->get());
    }

    public function myLands(Request $request)
    {
        $lands = $request->user()->lands()->with('soilAnalysis')->latest()->get();
        return response()->json($lands);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'surface_area' => 'required|numeric',
            'price' => 'required|numeric',
            'type' => 'required|in:sale,rent',
            'city' => 'required|string',
            'region' => 'required|string',
            // Soil data
            'ph' => 'nullable|numeric',
            'organic_matter' => 'nullable|numeric',
            'nitrogen' => 'nullable|numeric',
            'phosphorus' => 'nullable|numeric',
            'potassium' => 'nullable|numeric',
            'moisture' => 'nullable|numeric',
        ]);

        $land = $request->user()->lands()->create($request->only([
            'title', 'description', 'surface_area', 'price', 'type', 'city', 'region', 'latitude', 'longitude'
        ]));

        if ($request->hasAny(['ph', 'organic_matter', 'nitrogen', 'phosphorus', 'potassium', 'moisture'])) {
            $land->soilAnalysis()->create($request->only([
                'ph', 'organic_matter', 'nitrogen', 'phosphorus', 'potassium', 'moisture'
            ]));
        }

        return response()->json($land->load('soilAnalysis'), 201);
    }

    public function show(Land $land)
    {
        return response()->json($land->load(['owner', 'soilAnalysis']));
    }

    public function update(Request $request, Land $land)
    {
        if ($land->owner_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $land->update($request->all());

        if ($request->hasAny(['ph', 'organic_matter', 'nitrogen', 'phosphorus', 'potassium', 'moisture'])) {
            $land->soilAnalysis()->updateOrCreate([], $request->only([
                'ph', 'organic_matter', 'nitrogen', 'phosphorus', 'potassium', 'moisture'
            ]));
        }

        return response()->json($land->load('soilAnalysis'));
    }

    public function destroy(Land $land)
    {
        if ($land->owner_id !== Auth::id()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $land->delete();
        return response()->json(null, 204);
    }
}
