<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\JobOffer;

class JobOfferController extends Controller
{
    public function index(Request $request)
    {
        $query = JobOffer::with('employer')->where('is_active', true);

        if ($request->has('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        return response()->json($query->latest()->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'salary' => 'nullable|string',
            'location' => 'required|string',
            'type' => 'required|in:full-time,part-time,temporary',
        ]);

        $offer = $request->user()->jobOffers()->create($request->all());

        return response()->json($offer, 201);
    }

    public function show(JobOffer $jobOffer)
    {
        return response()->json($jobOffer->load('employer'));
    }

    public function update(Request $request, JobOffer $jobOffer)
    {
        if ($jobOffer->employer_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $jobOffer->update($request->all());

        return response()->json($jobOffer);
    }

    public function destroy(Request $request, JobOffer $jobOffer)
    {
        if ($jobOffer->employer_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $jobOffer->delete();
        return response()->json(null, 204);
    }
}
