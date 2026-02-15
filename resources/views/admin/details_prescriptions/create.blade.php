@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-lg p-4">
        <h3 class="mb-4 text-primary">Ajouter une prescription pour {{ $prescription->patient_name }}</h3>

        <form action="{{ route('admin.details_prescriptions.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id_prescription" value="{{ $prescription->id }}">

            <div class="table-responsive">
                <table class="table table-bordered" id="medicaments-table">
                    <thead class="table-primary">
                        <tr>
                            <th>Médicament</th>
                            <th>Forme</th>
                            <th>Dosage</th>
                            <th>Quantité</th>
                            <th>Fréquence</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="medicaments[0][id_medicament]" class="form-select" required>
                                    <option value="">Sélectionner un médicament</option>
                                    @foreach($medicaments as $medicament)
                                        <option value="{{ $medicament->id }}">{{ $medicament->name }} - {{ $medicament->description }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select name="medicaments[0][id_forme]" class="form-select" required>
                                    <option value="">Sélectionner une forme</option>
                                    @foreach($formes as $forme)
                                        <option value="{{ $forme->id }}">{{ $forme->nom }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select name="medicaments[0][id_dosage]" class="form-select" required>
                                    <option value="">Sélectionner un dosage</option>
                                    @foreach($dosages as $dosage)
                                        <option value="{{ $dosage->id }}">{{ $dosage->dosage }} {{ $dosage->unite }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="number" name="medicaments[0][amount]" class="form-control" required min="1"></td>
                            <td><input type="text" name="medicaments[0][frequency]" class="form-control" required placeholder="Ex: 3x/jour"></td>
                            <td><button type="button" class="btn btn-success add-btn" onclick="addRow()"><i class="fas fa-plus"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
                <a href="{{ route('admin.details_prescriptions.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Annuler</a>
            </div>
        </form>
    </div>
</div>

<!-- Include FontAwesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    let rowCount = 1;

    function addRow() {
        const table = document.getElementById('medicaments-table').getElementsByTagName('tbody')[0];
        const newRow = table.insertRow();

        newRow.innerHTML = `
            <td>
                <select name="medicaments[\${rowCount}][id_medicament]" class="form-select" required>
                    <option value="">Sélectionner un médicament</option>
                    @foreach($medicaments as $medicament)
                        <option value="{{ $medicament->id }}">{{ $medicament->name }} - {{ $medicament->description }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <select name="medicaments[\${rowCount}][id_forme]" class="form-select" required>
                    <option value="">Sélectionner une forme</option>
                    @foreach($formes as $forme)
                        <option value="{{ $forme->id }}">{{ $forme->nom }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <select name="medicaments[\${rowCount}][id_dosage]" class="form-select" required>
                    <option value="">Sélectionner un dosage</option>
                    @foreach($dosages as $dosage)
                        <option value="{{ $dosage->id }}">{{ $dosage->dosage }} {{ $dosage->unite }}</option>
                    @endforeach
                </select>
            </td>
            <td><input type="number" name="medicaments[\${rowCount}][amount]" class="form-control" required min="1"></td>
            <td><input type="text" name="medicaments[\${rowCount}][frequency]" class="form-control" required placeholder="Ex: 3x/jour"></td>
            <td><button type="button" class="btn btn-danger remove-btn" onclick="removeRow(this)"><i class="fas fa-trash-alt"></i></button></td>
        `;

        rowCount++;
    }

    function removeRow(button) {
        const row = button.parentNode.parentNode;
        row.parentNode.removeChild(row);
    }
</script>
@endsection
