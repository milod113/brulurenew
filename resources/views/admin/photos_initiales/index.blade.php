@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Photos Initiales de Brûlure</h1>
    <a href="{{ route('admin.photos_initiales.create') }}" class="btn btn-success mb-4">Ajouter Photo Initiale</a>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($photos as $photo)
            <tr>
                <td>{{ $photo->id }}</td>
                <td>{{ $photo->hospitalisation->patient->nom }} {{ $photo->hospitalisation->patient->prenom }}</td>
                <td>{{ $photo->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('admin.photos_initiales.show', $photo->id) }}" class="btn btn-info">Voir</a>
                    <a href="{{ route('admin.photos_initiales.edit', $photo->id) }}" class="btn btn-warning">Modifier</a>
                    <form action="{{ route('admin.photos_initiales.destroy', $photo->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
