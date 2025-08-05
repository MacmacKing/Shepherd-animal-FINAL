<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;
use Telegram\Bot\Api;



class BookingController extends Controller
{
    // Show booking form with available services
    public function create()
    {
        $services = Service::all();
        return view('bookings.create', compact('services'));
    }

    private function formatToE164PH($contact)
{
    $clean = preg_replace('/\D+/', '', $contact);

    if (str_starts_with($clean, '0')) {
        $clean = '63' . substr($clean, 1);
    }

    if (!str_starts_with($clean, '63')) {
        // fallback: assume it's correct already, but not local
        return '+'.$clean;
    }

    return '+'.$clean;
}

    // Store new booking
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pet_name' => 'required|string|max:255',
            'service_type' => 'required|string|max:255',
            'preferred_date' => 'required|date|after_or_equal:today',
            'preferred_time' => 'required',
            'contact' => 'required|string|max:20',
            'notes' => 'nullable|string',
        ]);
    
        try {
            Booking::create([
                'user_id' => auth()->id(),
                'pet_name' => $validated['pet_name'],
                'service_type' => $validated['service_type'],
                'preferred_date' => $validated['preferred_date'],
                'preferred_time' => $validated['preferred_time'],
                'contact' => $this->formatToE164PH($validated['contact']), // Format phone
                'notes' => $validated['notes'] ?? null,
                'status' => 'Pending',
            ]);
    
            return redirect()->route('bookings.dashboard')
                   ->with('success', 'Appointment booked successfully!');
        } catch (\Exception $e) {
            \Log::error('Booking failed: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Booking failed: ' . $e->getMessage());
        }
    }

    // User dashboard
    public function dashboard()
    {
        $bookings = auth()->user()->bookings()->latest()->paginate(5);
        return view('bookings.dashboard', compact('bookings'));
    }

    // Edit booking form
    public function edit($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        return view('bookings.edit', compact('booking'));
    }

    // Update booking
    public function update(Request $request, $id)
{
    $booking = Booking::findOrFail($id);

    if ($booking->user_id !== auth()->id()) {
        abort(403);
    }

    $validated = $request->validate([
        'pet_name' => 'required|string|max:255',
        'service_type' => 'required|string|max:255',
        'preferred_date' => 'required|date',
        'preferred_time' => 'required',
        'notes' => 'nullable|string',
    ]);

    $booking->update($validated);

    return redirect()->route('bookings.dashboard')->with('success', 'Appointment updated successfully.');
}


    // Delete booking
    public function destroy(Booking $booking)
{
    $booking->delete(); // Permanent deletion
    
    return redirect()->route('bookings.dashboard')
           ->with('success', 'Booking permanently deleted!');
}


public function processPayment(Booking $booking, Request $request)
{
    // Validate payment
    $validated = $request->validate([
        'payment_id' => 'required|string',
        'amount' => 'required|numeric'
    ]);

    // Update booking status
    $booking->update([
        'payment_status' => 'paid',
        'status' => 'confirmed',
        'payment_id' => $validated['payment_id'],
        'paid_amount' => $validated['amount']
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Payment processed successfully'
    ]);
}


    public function updateStatus(Request $request, Booking $booking)
    {
        $booking->status = $request->status;
        $booking->save();
    
        try {
            $telegram = new Api(env('TELEGRAM_BOT_TOKEN'));
    
            $status = $booking->status;
            $message = match ($status) {
                'Confirmed' => "🐾 Your Shepherd Clinic appointment has been *CONFIRMED*. See you soon!",
                'Completed' => "✅ Your appointment at Shepherd Clinic is now *COMPLETED*. Thank you!",
                'Cancelled' => "❌ Your appointment has been *CANCELLED*. Let us know if you want to rebook.",
                default => "📅 Your Shepherd Clinic appointment status: {$status}.",
            };
    
            // ✅ Replace with your actual chat ID
            $chatId = '5044895316'; // Example: 123456789
    
            $telegram->sendMessage([
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown',
            ]);
    
            \Log::info("📤 Telegram message sent to {$chatId}: {$message}");
        } catch (\Exception $e) {
            \Log::error("❌ Telegram sending failed: " . $e->getMessage());
        }
    
        return redirect()->route('dashboard')->with('success', 'Booking status updated!');
    }


    public function markAsPaid($bookingId)
{
    $booking = Booking::findOrFail($bookingId);
    
    // Verify payment via PayPal API (pseudo-code)
    $paymentVerified = $this->verifyPayPalPayment(request('payment_id'));
    
    if ($paymentVerified) {
        $booking->update([
            'payment_status' => 'paid',
            'status' => 'Confirmed' // Or keep as Pending if you want manual confirmation
        ]);
        
        // Send notification
        Mail::to($booking->user->email)->send(new BookingPaid($booking));
        
        return response()->json(['success' => true]);
    }
    
    return response()->json(['error' => 'Payment verification failed'], 400);
}

private function verifyPayPalPayment($paymentId)
{
    // Implement actual PayPal verification
    $client = new \GuzzleHttp\Client();
    $response = $client->get("https://api.paypal.com/v2/checkout/orders/{$paymentId}", [
        'headers' => [
            'Authorization' => 'Bearer ' . $this->getPayPalAccessToken(),
            'Accept' => 'application/json',
        ]
    ]);
    
    $data = json_decode($response->getBody(), true);
    return $data['status'] === 'COMPLETED';
}
    
    // Admin dashboard
    public function adminDashboard()
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $bookings = Booking::with('user')->latest()->paginate(10);
        return view('admin.dashboard', compact('bookings'));
    }
}
