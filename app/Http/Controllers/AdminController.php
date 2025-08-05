<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;
use App\Models\Pet;


class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403);

            $pets = Pet::with('user')->latest()->paginate(10);
    $bookings = Booking::with('user')->latest()->paginate(10);
    
    return view('admin.dashboard', compact('pets', 'bookings'));
    
        }
    
        // Appointments
        $appointments = Booking::with(['user', 'pet'])->latest()->get();
    
        // Pet records
        $pets = Pet::with('user')->get();
    
        // Bookings (with search and status filters)
        $query = Booking::with('user')->latest();
    
        if ($request->has('search') && $request->search !== null) {
            $search = $request->search;
    
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhere('pet_name', 'like', "%{$search}%");
        }
    
        if ($request->has('status') && $request->status !== null) {
            $query->where('status', $request->status);
        }
    
        $bookings = $query->paginate(10);
    
        // Return all data
        return view('admin.dashboard', compact('pets', 'bookings'));    }

    public function users()
    {
        $users = User::where('id', '!=', auth()->id())->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function makeAdmin(User $user)
    {
        $user->is_admin = true;
        $user->save();

        return back()->with('success', "{$user->name} is now an admin.");
    }

    public function revokeAdmin(User $user)
    {
        $user->is_admin = false;
        $user->save();

        return back()->with('success', "{$user->name}'s admin rights revoked.");
    }
}
