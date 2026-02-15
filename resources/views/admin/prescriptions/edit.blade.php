@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Prescription</h1>
    <form action="{{ route('admin.prescriptions.update', $prescription->id) }}" method="POST">
        @csrf
        @method('PATCH')
        <div class="form-group">
            <label for="patient_name">Patient Name</label>
            <input type="text" name="patient_name" class="form-control" value="{{ $prescription->patient_name }}" required>
        </div>
        <div class="form-group">
            <label for="date">Date of Prescription</label>
            <input type="date" name="date" class="form-control" value="{{ $prescription->date->format('Y-m-d') }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Prescription</button>
    </form>
</div>
@endsection
