@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add New Grade</h2>

    <form action="{{ route('admin.grades.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name_fr" class="form-label">Grade (Français)</label>
            <input type="text" id="name_fr" name="name_fr" class="form-control" required>

            <label for="name_ar" class="form-label">Grade (Arabe)</label>
            <input type="text" id="name_ar" name="name_ar" class="form-control" required>

            <label for="name_eng" class="form-label">Grade (Anglais)</label>
            <input type="text" id="name_eng" name="name_eng" class="form-control">
        </div>

        <div class="mb-3">
            <label for="id_corps" class="form-label">Select Corps</label>
            <select name="id_corps" id="id_corps" class="form-control" required>
                <option value="">Select Corps</option>
                @foreach($corps as $corp)
                    <option value="{{ $corp->id_corps }}">{{ $corp->name_fr }}</option> <!-- Assuming corps has a French name field -->
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Create Grade</button>
        <a href="{{ route('admin.grades.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
