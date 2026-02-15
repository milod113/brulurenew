@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add New Type Service</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.type_services.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="type_service">Type Service Name</label>
            <input type="text" class="form-control" id="type_service" name="type_service" required>
        </div>
        <button type="submit" class="btn btn-primary">Create Type Service</button>
        <a href="{{ route('admin.type_services.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
