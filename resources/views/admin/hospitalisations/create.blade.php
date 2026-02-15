@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Hospitalisation</h1>
    <form action="{{ route('admin.hospitalisations.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="patient_id">Patient</label>
            <select name="patient_id" class="form-control" required>
                <option value="">Select Patient</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->patient_id }}">{{ $patient->nom }} {{ $patient->prenom }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="date_admission">Date Admission</label>
            <input type="date" name="date_admission" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="date_sortie">Date Sortie</label>
            <input type="date" name="date_sortie" class="form-control">
        </div>

        <div class="form-group">
            <label for="motif_hospitalisation">Motif Hospitalisation</label>
            <input type="text" name="motif_hospitalisation" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="service_hospitalisation">Service Hospitalisation</label>
            <input type="text" name="service_hospitalisation" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="id_salle">Salle</label>
            <select name="id_salle" id="id_salle" class="form-control" required>
                <option value="">Select Salle</option>
                @foreach($salles as $salle)
                    <option value="{{ $salle->id }}">{{ $salle->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="id_lit">Lit</label>
            <select name="id_lit" id="id_lit" class="form-control" required>
                <option value="">Select Lit</option>
            </select>
        </div>


        <div class="form-group">
            <label for="medecin_traitant">Médecin Traitant</label>
            <input type="text" name="medecin_traitant" class="form-control">
        </div>

        <div class="form-group">
            <label for="notes">Notes</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Create Hospitalisation</button>
    </form>
</div>
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $('#id_salle').on('change', function () {
        var salleId = $(this).val();

        if (salleId) {
            $.ajax({
                url: '/admin/hospitalisations/get-lits-by-salle/' + salleId,
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    console.log("Data received:", data);
                    $('#id_lit').empty().append('<option value="">Select Lit</option>');
                    $.each(data, function (index, lit) {
                        $('#id_lit').append('<option value="' + lit.id + '">' + lit.numero + '</option>');
                    });
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                }
            });
        } else {
            $('#id_lit').empty().append('<option value="">Select Lit</option>');
        }
    });
});
</script>
@endpush

@stack('scripts')

@endsection
