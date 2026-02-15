@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add New Service</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="service_ar" class="form-label">Service Name (Arabic)</label>
            <input type="text" name="service_ar" class="form-control" id="service_ar" required>
        </div>

        <div class="mb-3">
            <label for="service_fr" class="form-label">Service Name (French)</label>
            <input type="text" name="service_fr" class="form-control" id="service_fr" required>
        </div>
        <div class="mb-3">
            <label for="service_fr" class="form-label">Service Name (English)</label>
            <input type="text" name="service_eng" class="form-control" id="service_eng" >
        </div>


        <div class="mb-3">
            <label for="type_service_id" class="form-label">Select Type Service</label>
            <select name="type_service_id" class="form-select" id="type_service_id" required>
                <option value="">Select Type Service</option>
                @foreach($typeServices as $typeService)
                    <option value="{{ $typeService->id }}">{{ $typeService->type_service }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Upload Image</label>
            <input type="file" name="image" class="form-control" id="image" accept="image/*">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control" id="description" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Create Service</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
