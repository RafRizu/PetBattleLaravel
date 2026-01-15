@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Edit Pet</h1>
        <form action="{{ route('admin.pets.update', $pet) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $pet->name }}" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" required>{{ $pet->description }}</textarea>
            </div>
            <div class="form-group">
                <label for="hp">HP</label>
                <input type="number" class="form-control" id="hp" name="hp" value="{{ $pet->hp }}"
                    required>
            </div>
            <div class="form-group">
                <label for="type">Type</label>
                <input type="text" class="form-control" id="type" name="type" value="{{ $pet->type }}"
                    required>
            </div>
            <div class="form-group">
                <label for="rarity">Rarity</label>
                <input type="text" class="form-control" id="rarity" name="rarity" value="{{ $pet->rarity }}"
                    required>
            </div>
            <button type="submit" class="btn btn-primary">Update Pet</button>
        </form>
    </div>
@endsection
