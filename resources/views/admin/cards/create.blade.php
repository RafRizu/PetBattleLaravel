@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Add New Card</h1>
        <form action="{{ route('admin.cards.store') }}" method="POST">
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
                <label for="damage">Damage</label>
                <input type="number" class="form-control" id="damage" name="damage" min="0" required>
            </div>
            <div class="form-group">
                <label for="heal">Heal</label>
                <input type="number" class="form-control" id="heal" name="heal" min="0" required>
            </div>
            <div class="form-group">
                <label for="shield">Shield</label>
                <input type="number" class="form-control" id="shield" name="shield" min="0" required>
            </div>
            <div class="form-group">
                <label for="type">Type (select multiple)</label>
                <select multiple class="form-control" id="type" name="type[]" required>
                    <option value="Slash">Slash</option>
                    <option value="Piercing">Piercing</option>
                    <option value="Magic">Magic</option>
                    <option value="Blunt">Blunt</option>
                </select>
            </div>
            <div class="form-group">
                <label for="ap_cost">AP Cost</label>
                <input type="number" class="form-control" id="ap_cost" name="ap_cost" min="0" required>
            </div>
            <button type="submit" class="btn btn-primary">Create Card</button>
        </form>
    </div>
@endsection
