@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Service</h1>

    <!-- Display validation errors -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form for editing the service -->
    <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH') <!-- This is important for PUT/PATCH requests -->

        <div class="form-group">
            <label for="service_ar">Service Name (Arabic)</label>
            <input type="text" class="form-control" id="service_ar" name="service_ar" value="{{ old('service_ar', $service->service_ar) }}" required>
        </div>

        <div class="form-group">
            <label for="service_fr">Service Name (French)</label>
            <input type="text" class="form-control" id="service_fr" name="service_fr" value="{{ old('service_fr', $service->service_fr) }}" required>
        </div>
        <div class="form-group">
            <label for="service_eng">Service Name (English)</label>
            <input type="text" class="form-control" id="service_eng" name="service_eng" value="{{ old('service_eng', $service->service_eng) }}">
        </div>



        <div class="form-group">
            <label for="type_service_id">Select Type Service</label>
            <select name="type_service_id" class="form-select" id="type_service_id" required>
                <option value="">Select Type Service</option>
                @foreach($typeServices as $typeService)
                    <option value="{{ $typeService->id }}" {{ $typeService->id == $service->type_service_id ? 'selected' : '' }}>
                        {{ $typeService->type_service }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="image">Upload New Image (Leave blank to keep current)</label>
            <input type="file" name="image" class="form-control" id="image" accept="image/*">
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" class="form-control" id="description" rows="3">{{ old('description', $service->description) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update Service</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
