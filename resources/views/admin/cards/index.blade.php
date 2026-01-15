@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Admin - Cards</h1>
        <a href="{{ route('admin.cards.create') }}" class="btn btn-primary">Add New Card</a>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Damage</th>
                    <th>Heal</th>
                    <th>Shield</th>
                    <th>AP Cost</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cards as $card)
                    <tr>
                        <td>{{ $card->id }}</td>
                        <td>{{ $card->name }}</td>
                        <td>{{ implode(', ', $card->type) }}</td>
                        <td>{{ $card->damage }}</td>
                        <td>{{ $card->heal }}</td>
                        <td>{{ $card->shield }}</td>
                        <td>{{ $card->ap_cost }}</td>
                        <td>
                            <a href="{{ route('admin.cards.show', $card) }}" class="btn btn-info">View</a>
                            <a href="{{ route('admin.cards.edit', $card) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('admin.cards.destroy', $card) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
