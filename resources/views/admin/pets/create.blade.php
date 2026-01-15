@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Add New Pet</h1>
        <form action="{{ route('admin.pets.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" required></textarea>
            </div>
            <div class="form-group">
                <label for="hp">HP</label>
                <input type="number" class="form-control" id="hp" name="hp" min="0" required>
            </div>
            <div class="form-group">
                <label for="type">Type</label>
                <select class="form-control" id="type" name="type" required>
                    <option value="">Select Type</option>
                    <option value="Slash">Slash</option>
                    <option value="Piercing">Piercing</option>
                    <option value="Magic">Magic</option>
                    <option value="Blunt">Blunt</option>
                </select>
            </div>
            <div class="form-group">
                <label for="rarity">Rarity</label>
                <select class="form-control" id="rarity" name="rarity" required>
                    <option value="">Select Rarity</option>
                    <option value="common">Common</option>
                    <option value="uncommon">Uncommon</option>
                    <option value="rare">Rare</option>
                    <option value="epic">Epic</option>
                    <option value="legendary">Legendary</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Create Pet</button>
        </form>
    </div>
@endsection
