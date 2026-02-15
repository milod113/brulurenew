@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="modern-heading">Add Famille de Medicament</h1>

    <form action="{{ route('admin.familles.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Create</button>
        <a href="{{ route('admin.familles.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
