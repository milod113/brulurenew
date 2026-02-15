@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Medicament</h1>
    <form action="{{ route('admin.medicaments.update', $medicament->id) }}" method="POST">
        @csrf
        @method('PATCH')
        <div class="form-group">
            <label for="name">Medicament Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $medicament->name) }}" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" class="form-control">{{ old('description', $medicament->description) }}</textarea>
        </div>
        <div class="form-group">
            <label for="price">Price</label>
            <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price', $medicament->price) }}" required>
        </div>
        <div class="form-group">
            <label for="id_famille">Famille</label>
            <select name="id_famille" class="form-control" required>
                <option value="">Select a Famille</option>
                @foreach($familles as $famille)
                    <option value="{{ $famille->id }}" {{ $medicament->id_famille == $famille->id ? 'selected' : '' }}>
                        {{ $famille->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Medicament</button>
    </form>
</div>
@endsection
