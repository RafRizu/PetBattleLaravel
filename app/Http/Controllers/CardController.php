<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cards = Card::all();
        return view('admin.cards.index', compact('cards'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cards.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'damage' => 'required|integer|min:0',
            'heal' => 'required|integer|min:0',
            'shield' => 'required|integer|min:0',
            'type' => 'required|array',
            'ap_cost' => 'required|integer|min:0',
        ]);

        Card::create([
            'name' => $request->name,
            'description' => $request->description,
            'damage' => $request->damage,
            'heal' => $request->heal,
            'shield' => $request->shield,
            'type' => json_encode($request->type),
            'ap_cost' => $request->ap_cost,
        ]);

        return redirect()->route('admin.cards.index')->with('success', 'Card created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $card = Card::findOrFail($id);
        return view('admin.cards.show', compact('card'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $card = Card::findOrFail($id);
        return view('admin.cards.edit', compact('card'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'damage' => 'required|integer|min:0',
            'heal' => 'required|integer|min:0',
            'shield' => 'required|integer|min:0',
            'type' => 'required|array',
            'ap_cost' => 'required|integer|min:0',
        ]);

        $card = Card::findOrFail($id);
        $card->update([
            'name' => $request->name,
            'description' => $request->description,
            'damage' => $request->damage,
            'heal' => $request->heal,
            'shield' => $request->shield,
            'type' => json_encode($request->type),
            'ap_cost' => $request->ap_cost,
        ]);

        return redirect()->route('admin.cards.index')->with('success', 'Card updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $card = Card::findOrFail($id);
        $card->delete();
        return redirect()->route('admin.cards.index')->with('success', 'Card deleted successfully.');
    }
}
