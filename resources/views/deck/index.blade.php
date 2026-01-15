@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>My Deck</h1>
        <h2>Current Deck ({{ count($deck->card_ids ?? []) }}/12)</h2>
        <div class="row">
            @if ($deck && $deck->card_ids)
                @foreach ($deck->card_ids as $cardId)
                    @php $card = Card::find($cardId) @endphp
                    @if ($card)
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $card->name }}</h5>
                                    <p class="card-text">{{ $card->description }}</p>
                                    <p>Type: {{ implode(', ', $card->type) }}</p>
                                    <p>Damage: {{ $card->damage }}, Heal: {{ $card->heal }}, Shield: {{ $card->shield }}
                                    </p>
                                    <p>AP Cost: {{ $card->ap_cost }}</p>
                                    <form action="{{ route('deck.remove', $card) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Remove</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            @endif
        </div>

        <h2>Available Cards</h2>
        <div class="row">
            @foreach ($cards as $card)
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $card->name }}</h5>
                            <p class="card-text">{{ $card->description }}</p>
                            <p>Type: {{ implode(', ', $card->type) }}</p>
                            <p>Damage: {{ $card->damage }}, Heal: {{ $card->heal }}, Shield: {{ $card->shield }}</p>
                            <p>AP Cost: {{ $card->ap_cost }}</p>
                            @if (count($deck->card_ids ?? []) < 12 && !in_array($card->id, $deck->card_ids ?? []))
                                <form action="{{ route('deck.add', $card) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success">Add to Deck</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
