@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Personne</h2>

    <form action="{{ route('admin.personne.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- First Name -->
        <div class="form-group">
            <label for="nom">First Name</label>
            <input type="text" class="form-control" name="nom" id="nom" required>
        </div>

        <!-- Last Name -->
        <div class="form-group">
            <label for="prenom">Last Name</label>
            <input type="text" class="form-control" name="prenom" id="prenom" required>
        </div>

        <!-- Date of Birth -->
        <div class="form-group">
            <label for="date_naissance">Date of Birth</label>
            <input type="date" class="form-control" name="date_naissance" id="date_naissance" required>
        </div>

        <!-- Address -->
        <div class="form-group">
            <label for="adresse">Address</label>
            <input type="text" class="form-control" name="adresse" id="adresse" required>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" name="email" id="email">
        </div>

        <!-- Telephone -->
        <div class="form-group">
            <label for="telephone">Telephone</label>
            <input type="text" class="form-control" name="telephone" id="telephone">
        </div>

        <!-- Corps -->
        <div class="form-group">
            <label for="id_corp">Corps</label>
            <select class="form-control" name="id_corp" id="id_corp" required>
                <option value="">Select Corps</option>
                @foreach($corps as $corp)
                    <option value="{{ $corp->id_corps }}">{{ $corp->name_fr }}</option>
                @endforeach
            </select>
        </div>

        <!-- Grade -->
        <div class="form-group">
            <label for="grade_id">Grade</label>
            <select class="form-control" name="grade_id" id="grade_id" required>
                <option value="">Select Grade</option>
                @foreach($grades as $grade)
                    <option value="{{ $grade->id_grade }}" data-corps="{{ $grade->id_corps }}">{{ $grade->name_fr }}</option>
                @endforeach
            </select>
        </div>

        <!-- Matricule -->
        <div class="form-group">
            <label for="matricule">Matricule</label>
            <input type="text" class="form-control" name="matricule" id="matricule" required>
        </div>

        <!-- Image Upload -->
        <div class="form-group">
            <label for="image">Upload Image</label>
            <input type="file" class="form-control" name="image" id="image" accept="image/*">
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Create Personne</button>
    </form>
</div>

<!-- JavaScript for Dynamic Grade Selection -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const corpsSelect = document.getElementById('id_corp');
        const gradeSelect = document.getElementById('grade_id');

        corpsSelect.addEventListener('change', function () {
            const selectedCorps = corpsSelect.value;

            // Show or hide grade options based on selected corps
            Array.from(gradeSelect.options).forEach(option => {
                if (option.value === "") {
                    option.style.display = "block"; // Show the default option
                } else {
                    option.style.display = (option.getAttribute('data-corps') === selectedCorps) ? "block" : "none";
                }
            });

            // Reset the grade selection if the corps changes
            gradeSelect.value = "";
        });
    });
</script>

@endsection
