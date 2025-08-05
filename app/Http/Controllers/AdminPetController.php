<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;
use App\Models\Booking;

use App\Models\User;

class AdminPetController extends Controller
{
    public function index(Request $request)
    {
        // Initialize the pet query with user relationship
        $petQuery = Pet::with('user');
    
        // Apply search filter if provided
        if ($search = $request->input('search')) {
            $petQuery->where(function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      });
            });
        }
    
        // Get paginated pets
        $pets = $petQuery->latest()->paginate(10);
        
        // Get paginated bookings (without search for now)
        $bookings = Booking::with('user')->latest()->paginate(10);
        
        return view('admin.dashboard', compact('pets', 'bookings'));
    }

    public function edit(Pet $pet)
    {
        return view('admin.pets.edit', compact('pet'));
    }

    public function update(Request $request, Pet $pet)
    {
        $request->validate([
            'name' => 'required',
            'breed' => 'required',
            'gender' => 'required|in:Male,Female',
            'age' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);
    
        $data = $request->only(['name', 'breed', 'gender', 'age', 'description']);
    
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
            $data['photo'] = $photoPath;
        }
    
        $pet->update($data);
    
        return redirect()->route('admin.pets.index')->with('success', 'Pet updated successfully.');
    }

    public function destroy(Pet $pet)
{
    try {
        $pet->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Pet deleted successfully');
    } catch (\Exception $e) {
        return redirect()->route('admin.dashboard')->with('error', 'Error deleting pet');
    }
}

    public function show(Pet $pet)
{
    return response()->json([
        'name' => $pet->name,
        'breed' => $pet->breed,
        'gender' => $pet->gender,
        'age' => $pet->age,
        'description' => $pet->description,
        'photo' => $pet->photo,
        'user' => [
            'name' => $pet->user->name,
            'email' => $pet->user->email
        ]
    ]);
}

}
