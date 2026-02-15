@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center mb-4"><i class="fas fa-heartbeat"></i> Create Hemodynamic Record</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.hemodynamics.store') }}" method="POST" class="bg-light p-4 rounded">
                @csrf

                <div class="mb-3">
                    <label for="hospitalisation_id" class="form-label"><i class="fas fa-hospital"></i> Select Hospitalisation</label>
                    <select name="hospitalisation_id" class="form-select custom-select" id="hospitalisation_id" required onchange="setSelectColor(this)">
                        <option value="">Select Hospitalisation</option>
                        @foreach($hospitalisations as $hospitalisation)
                            <option value="{{ $hospitalisation->hospitalisation_id }}">
                                {{ $hospitalisation->hospitalisation_id }} - {{ $hospitalisation->patient->prenom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="date" class="form-label"><i class="fas fa-calendar-alt"></i> Date</label>
                    <input type="date" class="form-control" id="date" name="date" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="time" class="form-label"><i class="fas fa-clock"></i> Heure</label>
                    <input type="time" class="form-control" id="time" name="time" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="heart_rate" class="form-label"><i class="fas fa-heart"></i> Heart Rate (bpm)</label>
                    <input type="number" class="form-control" id="heart_rate" name="heart_rate" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="blood_pressure_systolic" class="form-label"><i class="fas fa-tachometer-alt"></i> Blood Pressure Systolic (mmHg)</label>
                    <input type="number" class="form-control" id="blood_pressure_systolic" name="blood_pressure_systolic" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="blood_pressure_diastolic" class="form-label"><i class="fas fa-tachometer-alt"></i> Blood Pressure Diastolic (mmHg)</label>
                    <input type="number" class="form-control" id="blood_pressure_diastolic" name="blood_pressure_diastolic" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="hematocrit" class="form-label"><i class="fas fa-flask"></i> Hematocrit (%)</label>
                    <input type="number" step="0.01" class="form-control" id="hematocrit" name="hematocrit" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="hemoglobin" class="form-label"><i class="fas fa-flask"></i> Hemoglobin (g/dL)</label>
                    <input type="number" step="0.01" class="form-control" id="hemoglobin" name="hemoglobin" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="lactate" class="form-label"><i class="fas fa-flask"></i> Lactate (mmol/L)</label>
                    <input type="number" step="0.01" class="form-control" id="lactate" name="lactate" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="urine_output" class="form-label"><i class="fas fa-tint"></i> Urine Output (mL/h)</label>
                    <input type="number" class="form-control" id="urine_output" name="urine_output" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="fluid_intake" class="form-label"><i class="fas fa-tint"></i> Fluid Intake (mL)</label>
                    <input type="number" class="form-control" id="fluid_intake" name="fluid_intake" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="pvc" class="form-label"><i class="fas fa-tachometer-alt"></i> PVC (cmH2O)</label>
                    <input type="number" step="0.01" class="form-control" id="pvc" name="pvc" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="temperature" class="form-label"><i class="fas fa-thermometer-half"></i> Temperature (°C)</label>
                    <input type="number" step="0.01" class="form-control" id="temperature" name="temperature" required oninput="setInputColor(this)">
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label"><i class="fas fa-sticky-note"></i> Notes</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3" oninput="setInputColor(this)"></textarea>
                </div>

                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Hemodynamic Record</button>
            </form>
        </div>
    </div>
</div>

<script>
    function setInputColor(inputElement) {
        if (inputElement.value) {
            inputElement.style.backgroundColor = '#add8e6'; // Light blue for filled inputs
        } else {
            inputElement.style.backgroundColor = ''; // Reset background color if empty
        }
    }

    function setSelectColor(selectElement) {
        if (selectElement.value !== '') {
            selectElement.style.backgroundColor = 'grey'; // Set to grey if selected
            selectElement.style.color = 'white';
        } else {
            selectElement.style.backgroundColor = ''; // Reset color
        }
    }
</script>

<style>
    /* Custom Selector Styling */
    .custom-select {
        appearance: none; /* Remove default arrow */
        background-color: #fff;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        padding: 0.375rem 1.75rem 0.375rem 0.75rem;
        font-size: 1rem;
        line-height: 1.5;
        color: #495057;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 1rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .custom-select:focus {
        border-color: #80bdff;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .custom-select:hover {
        border-color: #80bdff;
    }

    /* General Form Styling */
    .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 5px rgba(128, 189, 255, 0.5);
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
    }

    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }

    .bg-light {
        background-color: #f8f9fa !important;
    }

    .shadow-sm {
        box-shadow: 0 .125rem .25rem rgba(0,0,0,.075) !important;
    }

    .rounded {
        border-radius: 0.25rem !important;
    }

    .text-center {
        text-align: center !important;
    }

    .mb-4 {
        margin-bottom: 1.5rem !important;
    }

    .d-grid {
        display: grid !important;
    }

    .gap-2 {
        gap: 0.5rem !important;
    }

    .d-md-flex {
        display: flex !important;
    }

    .justify-content-md-end {
        justify-content: flex-end !important;
    }

    .me-md-2 {
        margin-right: 0.5rem !important;
    }
</style>
@endsection
