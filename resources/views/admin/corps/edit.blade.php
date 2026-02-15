@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Corps</h2>

    <form action="{{ route('admin.corps.update', $corps->id_corps) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name_fr">Corps (Français)</label>
            <input type="text" name="name_fr" class="form-control" id="name_fr" value="{{ old('name_fr', $corps->name_fr) }}" required>

            <label for="name_ar">Corps (Arabe)</label>
            <input type="text" name="name_ar" class="form-control" id="name_ar" value="{{ old('name_ar', $corps->name_ar) }}" required>

            <label for="name_eng">Corps (Anglais)</label>
            <input type="text" name="name_eng" class="form-control" id="name_eng" value="{{ old('name_eng', $corps->name_eng) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Corps</button>
        <a href="{{ route('admin.corps.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
