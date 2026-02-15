@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="modern-heading">Familles de Medicament</h1>

    <a href="{{ route('admin.familles.create') }}" class="btn btn-success mb-4">
        <i class="fas fa-plus"></i> Add Famille
    </a>

    <div class="table-responsive">
        <table class="table table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Description</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($familles as $famille)
                <tr>
                    <td>{{ $famille->id }}</td>
                    <td>{{ $famille->nom }}</td>
                    <td>{{ $famille->description }}</td>
                    <td>
                        <a href="{{ route('admin.familles.edit', $famille->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.familles.destroy', $famille->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
