@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Personne</h2>

    <form action="{{ route('admin.personne.update', $personne->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- First Name -->
        <div class="form-group">
            <label for="nom">First Name</label>
            <input type="text" class="form-control" name="nom" id="nom" value="{{ old('nom', $personne->nom) }}" required>
        </div>

        <!-- Last Name -->
        <div class="form-group">
            <label for="prenom">Last Name</label>
            <input type="text" class="form-control" name="prenom" id="prenom" value="{{ old('prenom', $personne->prenom) }}" required>
        </div>

        <!-- Date of Birth -->
        <div class="form-group">
            <label for="date_naissance">Date of Birth</label>
            <input type="date" class="form-control" name="date_naissance" id="date_naissance" value="{{ old('date_naissance', $personne->date_naissance) }}" required>
        </div>

        <!-- Address -->
        <div class="form-group">
            <label for="adresse">Address</label>
            <input type="text" class="form-control" name="adresse" id="adresse" value="{{ old('adresse', $personne->adresse) }}" required>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" name="email" id="email" value="{{ old('email', $personne->email) }}" required>
        </div>

        <!-- Telephone -->
        <div class="form-group">
            <label for="telephone">Telephone</label>
            <input type="text" class="form-control" name="telephone" id="telephone" value="{{ old('telephone', $personne->telephone) }}" required>
        </div>

        <!-- Corps Selector -->
        <div class="form-group">
            <label for="id_corp">Corps</label>
            <select class="form-control" name="id_corp" id="id_corp" required>
                <option value="">Select Corps</option>
                @foreach($corps as $corpsItem)
                    <option value="{{ $corpsItem->id_corps }}" {{ old('id_corp', $personne->id_corp) == $corpsItem->id_corps ? 'selected' : '' }}>
                        {{ $corpsItem->name_fr }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Grade Selector -->
        <div class="form-group">
            <label for="grade_id">Grade</label>
            <select class="form-control" name="grade_id" id="grade_id" required>
                <option value="">Select Grade</option>
                @foreach($grades as $grade)
                    <option value="{{ $grade->id_grade }}" data-corps="{{ $grade->id_corps }}" {{ old('grade_id', $personne->grade_id) == $grade->id_grade ? 'selected' : '' }}>
                        {{ $grade->name_fr }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Matricule -->
        <div class="form-group">
            <label for="matricule">Matricule</label>
            <input type="text" class="form-control" name="matricule" id="matricule" value="{{ old('matricule', $personne->matricule) }}" required>
        </div>

        <!-- Current Image Display -->
        @if($personne->image)
            <div class="form-group">
                <label>Current Image</label><br>
                <img src="{{ asset('storage/' . $personne->image) }}" alt="Current Image" style="max-width: 200px; max-height: 200px;">
            </div>
        @endif

        <!-- New Image Upload -->
        <div class="form-group">
            <label for="image">Upload New Image (optional)</label>
            <input type="file" class="form-control" name="image" id="image" accept="image/*">
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Update Personne</button>
    </form>
</div>

<!-- JavaScript for Dynamic Grade Selection -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const corpsSelect = document.getElementById('id_corp');
        const gradeSelect = document.getElementById('grade_id');

        // Function to filter grades based on selected corps
        function filterGrades() {
            const selectedCorps = corpsSelect.value;

            // Show or hide grade options based on selected corps
            Array.from(gradeSelect.options).forEach(option => {
                option.style.display = (option.value === "" || option.getAttribute('data-corps') === selectedCorps) ? "block" : "none";
            });

            // Reset the grade selection if the corps is not applicable
            if (gradeSelect.value && gradeSelect.querySelector(`option[value="${gradeSelect.value}"]`).style.display === "none") {
                gradeSelect.value = "";
            }
        }

        // Initial filter when the page loads
        filterGrades();

        // Add event listener for corps selection change
        corpsSelect.addEventListener('change', filterGrades);
    });
</script>
@endsection
