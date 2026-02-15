@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-lg p-4">
        <h3 class="mb-4 text-primary"><i class="fas fa-prescription"></i> Détails de la Prescription</h3>

        <!-- Informations du patient -->
        <div class="card mb-4">
            <div class="card-body">
                @php
                    use Carbon\Carbon;

                    // Assuming date_naissance is available on the patient model
                    $dateNaissance = $prescription->hospitalisation->patient->date_de_naissance;
                    $age = Carbon::parse($dateNaissance)->age; // Calculate age
                @endphp

                <h5 class="card-title"><i class="fas fa-user"></i> Patient: {{ $prescription->hospitalisation->patient->prenom }} {{ $prescription->hospitalisation->patient->nom }}</h5>
                <p class="mb-1"><strong>Âge :</strong> {{ $age }} ans</p>
                <p class="mb-1"><strong>Médecin Prescrivant :</strong> {{ $prescription->personne->nom }} {{ $prescription->personne->prenom }}</p>
                <p class="mb-1"><strong>Service :</strong>service de chirurgie plastique, reconstructrice et brûlés </p>
            </div>
        </div>

        <!-- Tableau des médicaments prescrits -->
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>Médicament</th>
                        <th>Forme</th>
                        <th>Dosage</th>
                        <th>Quantité</th>
                        <th>Fréquence</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($details as $detail)
                        <tr>
                            <td>{{ $detail->medicament->name }}</td>
                            <td>{{ $detail->forme->nom ?? 'N/A' }}</td>
                            <td>{{ $detail->dosage->dosage }} {{ $detail->dosage->unite }}</td>
                            <td>{{ $detail->amount }}</td>
                            <td>{{ $detail->frequency }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Boutons d'action -->
        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('admin.details_prescriptions.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
            <div>
                <a href="{{ route('admin.details_prescriptions.edit', $prescription->id) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Modifier</a>
                <a href="{{ route('admin.prescriptions.print', $prescription->id) }}" class="btn btn-success"><i class="fas fa-print"></i> Imprimer</a>
            </div>
        </div>
    </div>
</div>

<!-- Include FontAwesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection
