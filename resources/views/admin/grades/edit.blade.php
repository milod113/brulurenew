@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Grade</h2>

    <form action="{{ route('admin.grades.update', $grade->id_grade) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name_fr" class="form-label">grade (Français)</label>
            <input type="text" id="name_fr" name="name_fr" class="form-control" value="{{ old('name_fr', $grade->name_fr) }}" required>

            <label for="name_ar" class="form-label">grade (Arabe)</label>
            <input type="text" id="name_ar" name="name_ar" class="form-control" value="{{ old('name_ar', $grade->name_ar) }}" required>

            <label for="name_eng" class="form-label">grade (Anglais)</label>
            <input type="text" id="name_eng" name="name_eng" class="form-control" value="{{ old('name_eng', $grade->name_eng) }}" required>
        </div>

        <div class="mb-3">
            <label for="id_corps" class="form-label">Select Corps</label>
            <select name="id_corps" id="id_corps" class="form-control" required>
                <option value="">Select Corps</option>
                @foreach($corps as $corp)
                    <option value="{{ $corp->id_corps }}" {{ $corp->id_corps == $grade->id_corps ? 'selected' : '' }}>
                        {{ $corp->libelle }} <!-- Assuming corps has a 'name' field -->
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Grade</button>
        <a href="{{ route('admin.grades.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
