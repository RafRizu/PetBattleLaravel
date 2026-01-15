@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Admin - Pets</h1>
        <a href="{{ route('admin.pets.create') }}" class="btn btn-primary">Add New Pet</a>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>HP</th>
                    <th>Rarity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pets as $pet)
                    <tr>
                        <td>{{ $pet->id }}</td>
                        <td>{{ $pet->name }}</td>
                        <td>{{ $pet->type }}</td>
                        <td>{{ $pet->hp }}</td>
                        <td>{{ $pet->rarity }}</td>
                        <td>
                            <a href="{{ route('admin.pets.show', $pet) }}" class="btn btn-info">View</a>
                            <a href="{{ route('admin.pets.edit', $pet) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('admin.pets.destroy', $pet) }}" method="POST" style="display:inline;">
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
