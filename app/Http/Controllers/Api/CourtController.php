<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourtResource;
use App\Models\Court;
use Illuminate\Http\Request;

class CourtController extends Controller
{
    public function index()
    {
        // Eager loading relasi bookings + Pagination
        $courts = Court::with('bookings')->paginate(10);
        return CourtResource::collection($courts);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sport_type' => 'required|string|max:100',
            'hourly_rate' => 'required|integer|min:10000',
            'is_active' => 'sometimes|boolean',
        ]);

        $court = Court::create($validated);

        return (new CourtResource($court))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Court $court)
    {
        $court->load('bookings');
        return new CourtResource($court);
    }

    public function update(Request $request, Court $court)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'sport_type' => 'sometimes|required|string|max:100',
            'hourly_rate' => 'sometimes|required|integer|min:10000',
            'is_active' => 'sometimes|boolean',
        ]);

        $court->update($validated);
        return new CourtResource($court);
    }

    public function destroy(Court $court)
    {
        $court->delete();
        return response()->json([
            'message' => 'Data lapangan berhasil dihapus'
        ], 200);
    }
}
