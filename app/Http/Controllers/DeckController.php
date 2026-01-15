<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Deck;
use App\Models\User;
use Illuminate\Http\Request;

class DeckController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $deck = Deck::where('user_id', $user->id)->first();
        $cards = Card::all();

        return view('deck.index', compact('deck', 'cards'));
    }

    public function addCard(Card $card)
    {
        $user = auth()->user();
        $deck = Deck::firstOrCreate(['user_id' => $user->id], ['card_ids' => []]);

        $cardIds = $deck->card_ids ?? [];

        if (count($cardIds) < 12 && !in_array($card->id, $cardIds)) {
            $cardIds[] = $card->id;
            $deck->update(['card_ids' => $cardIds]);
        }

        return redirect()->route('deck.index')->with('success', 'Card added to deck.');
    }

    public function removeCard(Card $card)
    {
        $user = auth()->user();
        $deck = Deck::where('user_id', $user->id)->first();

        if ($deck) {
            $cardIds = $deck->card_ids ?? [];
            $cardIds = array_diff($cardIds, [$card->id]);
            $deck->update(['card_ids' => array_values($cardIds)]);
        }

        return redirect()->route('deck.index')->with('success', 'Card removed from deck.');
    }
}
