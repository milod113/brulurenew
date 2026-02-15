@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Type Service</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.type_services.update', $typeService->id) }}" method="POST">
        @csrf
        @method('PATCH')
        <div class="form-group">
            <label for="type_service">Type Service Name</label>
            <input type="text" class="form-control" id="type_service" name="type_service" value="{{ old('type_service', $typeService->type_service) }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Type Service</button>
        <a href="{{ route('admin.type_services.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
