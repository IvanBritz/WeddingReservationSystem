<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Venue;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        return Reservation::with(['user','venue','package','payments'])->paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'venue_id' => 'required|exists:venues,id',
            'package_id' => 'required|exists:packages,id',
            'wedding_date' => 'required|date',
            'reservation_date' => 'required|date',
            'status' => 'nullable|string'
        ]);

        $exists = Reservation::where('venue_id', $data['venue_id'])
            ->whereDate('wedding_date', $data['wedding_date'])
            ->whereNotIn('status', ['cancelled'])
            ->exists();
        if ($exists) {
            return response()->json(['message' => 'Venue already reserved on this date'], 422);
        }

        $reservation = Reservation::create($data);
        return response()->json($reservation->load(['user','venue','package']), 201);
    }

    public function show(Reservation $reservation)
    {
        return $reservation->load(['user','venue','package','payments']);
    }

    public function update(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'venue_id' => 'sometimes|exists:venues,id',
            'package_id' => 'sometimes|exists:packages,id',
            'wedding_date' => 'sometimes|date',
            'reservation_date' => 'sometimes|date',
            'status' => 'nullable|string'
        ]);

        if (isset($data['venue_id']) && isset($data['wedding_date'])) {
            $exists = Reservation::where('venue_id', $data['venue_id'])
                ->whereDate('wedding_date', $data['wedding_date'])
                ->where('id', '!=', $reservation->id)
                ->whereNotIn('status', ['cancelled'])
                ->exists();
            if ($exists) {
                return response()->json(['message' => 'Venue already reserved on this date'], 422);
            }
        }

        $reservation->update($data);
        return $reservation->load(['user','venue','package','payments']);
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return response()->noContent();
    }
}

