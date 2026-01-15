<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pets = Pet::all();
        return view('admin.pets.index', compact('pets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pets.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'hp' => 'required|integer|min:0',
            'type' => 'required|string|max:255',
            'rarity' => 'required|string|max:255',
        ]);

        Pet::create($request->only('name', 'description', 'hp', 'type', 'rarity'));

        return redirect()->route('admin.pets.index')->with('success', 'Pet created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pet = Pet::findOrFail($id);
        return view('admin.pets.show', compact('pet'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pet = Pet::findOrFail($id);
        return view('admin.pets.edit', compact('pet'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'hp' => 'required|integer|min:0',
            'type' => 'required|string|max:255',
            'rarity' => 'required|string|max:255',
        ]);

        $pet = Pet::findOrFail($id);
        $pet->update($request->only('name', 'description', 'hp', 'type', 'rarity'));

        return redirect()->route('admin.pets.index')->with('success', 'Pet updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pet = Pet::findOrFail($id);
        $pet->delete();
        return redirect()->route('admin.pets.index')->with('success', 'Pet deleted successfully.');
    }
}
