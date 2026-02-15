@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Medicament</h1>
    <form action="{{ route('admin.medicaments.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Medicament Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="form-group">
            <label for="id_famille">Famille</label>
            <select name="id_famille" class="form-control" required>
                <option value="">Select a Famille</option>
                @foreach($familles as $famille)
                    <option value="{{ $famille->id }}">{{ $famille->nom }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Create Medicament</button>
    </form>
</div>
@endsection
