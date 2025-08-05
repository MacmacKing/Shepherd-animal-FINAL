<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Pet;
use App\Models\User;

class AdminBookingController extends Controller
{
    public function show($id)
    {
        $booking = Booking::findOrFail($id);

        return response()->json([
            'pet_name' => $booking->pet_name,
            'owner_name' => $booking->user->name ?? 'Unknown', // assuming relationship
            'service_type' => $booking->service_type,
            'date' => $booking->preferred_date,
            'time' => $booking->preferred_time,
            'status' => $booking->status,
            'notes' => $booking->notes,
            'contact' => $booking->contact,
        ]);
    }



    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        return view('admin.bookings.edit', compact('booking'));
    }



    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update([
            'pet_name' => $request->pet_name,
            'service_type' => $request->service_type,
            'contact' => $request->contact,
            'preferred_date' => $request->preferred_date,
            'preferred_time' => $request->preferred_time,
            'notes' => $request->notes,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Booking updated successfully.');
    }


    public function destroy($id)
{
    try {
        $booking = Booking::findOrFail($id);
        $booking->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Booking deleted successfully'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error deleting booking: ' . $e->getMessage()
        ], 500);
    }
}
}