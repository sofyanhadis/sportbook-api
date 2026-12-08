<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Court;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        // Eager loading relasi court + Pagination
        $bookings = Booking::with('court')->latest()->paginate(10);
        return BookingResource::collection($bookings);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'court_id' => 'required|exists:courts,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'duration_hours' => 'required|integer|min:1|max:12',
            'status' => 'sometimes|in:pending,confirmed,cancelled',
        ]);

        $court = Court::findOrFail($validated['court_id']);
        $validated['total_price'] = $court->hourly_rate * $validated['duration_hours'];

        $booking = Booking::create($validated);
        $booking->load('court');

        return (new BookingResource($booking))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Booking $booking)
    {
        $booking->load('court');
        return new BookingResource($booking);
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'court_id' => 'sometimes|required|exists:courts,id',
            'customer_name' => 'sometimes|required|string|max:255',
            'customer_phone' => 'sometimes|required|string|max:20',
            'booking_date' => 'sometimes|required|date',
            'start_time' => 'sometimes|required|date_format:H:i',
            'duration_hours' => 'sometimes|required|integer|min:1|max:12',
            'status' => 'sometimes|in:pending,confirmed,cancelled',
        ]);

        if (isset($validated['court_id']) || isset($validated['duration_hours'])) {
            $courtId = $validated['court_id'] ?? $booking->court_id;
            $duration = $validated['duration_hours'] ?? $booking->duration_hours;
            $court = Court::findOrFail($courtId);
            $validated['total_price'] = $court->hourly_rate * $duration;
        }

        $booking->update($validated);
        $booking->load('court');

        return new BookingResource($booking);
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return response()->json([
            'message' => 'Data booking berhasil dihapus'
        ], 200);
    }
}
