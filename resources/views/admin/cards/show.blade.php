@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Card Details</h1>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $card->name }}</h5>
                <p class="card-text">{{ $card->description }}</p>
                <p><strong>Type:</strong> {{ implode(', ', $card->type) }}</p>
                <p><strong>Damage:</strong> {{ $card->damage }}</p>
                <p><strong>Heal:</strong> {{ $card->heal }}</p>
                <p><strong>Shield:</strong> {{ $card->shield }}</p>
                <p><strong>AP Cost:</strong> {{ $card->ap_cost }}</p>
            </div>
        </div>
        <a href="{{ route('admin.cards.index') }}" class="btn btn-secondary">Back to Cards</a>
    </div>
@endsection
