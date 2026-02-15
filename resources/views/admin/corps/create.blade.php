@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Corps</h2>

    <form action="{{ route('admin.corps.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="libelle_fr">Corps (Français)</label>
            <input type="text" name="name_fr" class="form-control" id="name_fr" required>

            <label for="libelle_ar">Corps (Arabe)</label>
            <input type="text" name="name_ar" class="form-control" id="name_ar" required>

            <label for="libelle_eng">Corps (Anglais)</label>
            <input type="text" name="name_eng" class="form-control" id="name_eng" required>
        </div>

        <button type="submit" class="btn btn-primary">Add Corps</button>
        <a href="{{ route('admin.corps.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
