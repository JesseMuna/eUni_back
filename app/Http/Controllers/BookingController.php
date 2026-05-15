<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request) {
        
    $request->validate([
        'tutor_id' => 'required|exists:users,id',
        'unit_id' => 'required|exists:units,id',
        'session_length' => 'required|in:30 mins,1 hour,1.5 hours,2 hours',
        'scheduled_at' => 'nullable|date|after:now'
    ]);

    $booking = Booking::create([
        'student_id' => $request->user()->id,
        'tutor_id' => $request->tutor_id,
        'unit_id' => $request->unit_id,
        'session_length' => $request->session_length,
        'scheduled_at' => $request->scheduled_at,
        'status' => 'pending',
    ]);

    return response()->json([
        'booking' => $booking
    ],201);
    }

    public function index(Request $request) {
        $bookings = Booking::where('student_id', $request->user()->id)
            ->with(['tutor:id,name,university', 'unit:id,name'])
            ->latest()
            ->get();

            return response()->json(['bookings' => $bookings]);
    }

    public function tutorBookings(Request $request){
        $bookings = Booking::where('tutor_id', $request->user()->id)
            ->with(['student:id,name,email,university', 'unit:id,name'])
            ->latest()
            ->get();

             \Log::info('Tutor bookings:', $bookings->toArray());

        return response()->json(['bookings' => $bookings]);
    }

    public function updateStatus(Request $request, Booking $booking){
    if($booking->tutor_id !== $request->user()->id){
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $request->validate([
        'status' => 'required|in:accepted,rejected'
    ]);

    $booking->update([
        'status' => $request->status
    ]);

    $booking->load(['student:id,name,email,university', 'unit:id,name']);

    return response()->json(['booking' => $booking]);
}

public function destroy(Request $request, Booking $booking) {
    $user = $request->user();

    if ($booking->student_id !== $user->id && $booking->tutor_id !== $user->id) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    if ($booking->status === 'pending') {
        return response()->json(['message' => 'Cannot delete a pending request'], 422);
    }

    $booking->delete();
    return response()->json(['message' => 'Booking deleted']);
}
}
