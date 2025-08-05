<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::where('user_id', Auth::id())->paginate(5);
        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        return view('pets.create');
    }

    public function store(Request $request)
        {
            $request->validate([
                'name' => 'required|string|max:255',
                'breed' => 'nullable|string|max:255',
                'gender' => 'nullable|string|max:20',
                'age' => 'nullable|integer|min:0',
                'description' => 'nullable|string|max:1000',
                'photo' => 'nullable|image|max:2048',
            ]);

            \Log::info('Authenticated user ID: ' . Auth::id());

            $pet = new Pet();
            $pet->user_id = Auth::id();
            $pet->name = $request->name;
            $pet->breed = $request->breed;
            $pet->gender = $request->gender;
            $pet->age = $request->age;
            $pet->description = $request->description;
            $pet->photo = null;

            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('photos', 'public');
                $pet->photo = $photoPath;
            }

            $pet->save();

            return redirect()->route('pets.index')->with('success', 'Pet saved!');
        }



    public function show(Pet $pet)
    {
        $this->authorizePet($pet);
        return view('pets.show', compact('pet'));
    }

    public function edit(Pet $pet)
    {
        $this->authorizePet($pet);
        return view('pets.edit', compact('pet'));
    }

    public function update(Request $request, Pet $pet)
    {
        $this->authorizePet($pet);

        $request->validate([
            'name' => 'required',
            'breed' => 'nullable|string',
            'gender' => 'nullable|string',
            'age' => 'nullable|integer',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'breed', 'gender', 'age']);
        $data['description'] = $request->description;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
            $data['photo'] = $photoPath;
        }
        
        $pet->update($data);

        return redirect()->route('pets.index')->with('success', 'Pet updated!');
    }

    public function destroy(Pet $pet)
    {
        $this->authorizePet($pet);
        $pet->delete();

        return redirect()->route('pets.index')->with('success', 'Pet deleted.');
    }

    private function authorizePet(Pet $pet)
    {
        if ($pet->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
