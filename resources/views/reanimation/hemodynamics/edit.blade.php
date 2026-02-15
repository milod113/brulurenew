@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center mb-4">Edit Hemodynamic Record</h1>

    <form action="{{ route('admin.hemodynamics.update', $hemodynamic->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label for="hospitalisation_id" class="form-label">Select Hospitalisation</label>
            <select name="hospitalisation_id" class="form-select" id="hospitalisation_id" required>
                <option value="">Select Hospitalisation</option>
                @foreach($hospitalisations as $hospitalisation)
                    <option value="{{ $hospitalisation->hospitalisation_id }}"
                        {{ $hospitalisation->hospitalisation_id == $hemodynamic->hospitalisation_id ? 'selected' : '' }}>
                        {{ $hospitalisation->hospitalisation_id }} - {{ $hospitalisation->patient->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" class="form-control" id="date" name="date" value="{{ $hemodynamic->date }}" required>
        </div>

        <div class="mb-3">
            <label for="time" class="form-label">Heure</label>
            <input type="time" class="form-control" id="time" name="time" value="{{ $hemodynamic->time }}" required>
        </div>

        <div class="mb-3">
            <label for="heart_rate" class="form-label">Heart Rate (bpm)</label>
            <input type="number" class="form-control" id="heart_rate" name="heart_rate" value="{{ $hemodynamic->heart_rate }}" required>
        </div>

        <div class="mb-3">
            <label for="blood_pressure_systolic" class="form-label">Blood Pressure Systolic (mmHg)</label>
            <input type="number" class="form-control" id="blood_pressure_systolic" name="blood_pressure_systolic" value="{{ $hemodynamic->blood_pressure_systolic }}" required>
        </div>

        <div class="mb-3">
            <label for="blood_pressure_diastolic" class="form-label">Blood Pressure Diastolic (mmHg)</label>
            <input type="number" class="form-control" id="blood_pressure_diastolic" name="blood_pressure_diastolic" value="{{ $hemodynamic->blood_pressure_diastolic }}" required>
        </div>

        <div class="mb-3">
            <label for="hematocrit" class="form-label">Hematocrit (%)</label>
            <input type="number" step="0.01" class="form-control" id="hematocrit" name="hematocrit" value="{{ $hemodynamic->hematocrit }}" required>
        </div>

        <div class="mb-3">
            <label for="hemoglobin" class="form-label">Hemoglobin (g/dL)</label>
            <input type="number" step="0.01" class="form-control" id="hemoglobin" name="hemoglobin" value="{{ $hemodynamic->hemoglobin }}" required>
        </div>

        <div class="mb-3">
            <label for="lactate" class="form-label">Lactate (mmol/L)</label>
            <input type="number" step="0.01" class="form-control" id="lactate" name="lactate" value="{{ $hemodynamic->lactate }}" required>
        </div>

        <div class="mb-3">
            <label for="urine_output" class="form-label">Urine Output (mL/h)</label>
            <input type="number" class="form-control" id="urine_output" name="urine_output" value="{{ $hemodynamic->urine_output }}" required>
        </div>

        <div class="mb-3">
            <label for="fluid_intake" class="form-label">Fluid Intake (mL)</label>
            <input type="number" class="form-control" id="fluid_intake" name="fluid_intake" value="{{ $hemodynamic->fluid_intake }}" required>
        </div>

        <div class="mb-3">
            <label for="pvc" class="form-label">PVC (cmH2O)</label>
            <input type="number" step="0.01" class="form-control" id="pvc" name="pvc" value="{{ $hemodynamic->pvc }}" required>
        </div>

        <div class="mb-3">
            <label for="temperature" class="form-label">Temperature (°C)</label>
            <input type="number" step="0.01" class="form-control" id="temperature" name="temperature" value="{{ $hemodynamic->temperature }}" required>
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea class="form-control" id="notes" name="notes" rows="3">{{ $hemodynamic->notes }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update Hemodynamic Record</button>
    </form>
</div>
@endsection
