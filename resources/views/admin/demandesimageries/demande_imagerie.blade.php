@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0 rounded-lg">
        <div class="card-header bg-primary text-white py-3">
            <h3 class="mb-0">Demander des imageries pour :
                <strong>{{ $hospitalisation->patient->prenom }} {{ $hospitalisation->patient->nom }}</strong>
            </h3>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.demande-imagery.storeImageries', $hospitalisation->hospitalisation_id) }}" method="POST">
                @csrf

                <div class="mb-4">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-primary"></i>
                        </span>
                        <input type="text" id="imagerie-search" class="form-control border-start-0 ps-0"
                               placeholder="Rechercher une imagerie..." aria-label="Rechercher une imagerie">
                    </div>
                </div>

                <div class="mb-4 border rounded-3 p-3 bg-light" style="max-height: 400px; overflow-y: auto;">
                    <h5 class="text-muted mb-3">Sélectionnez les imageries à demander</h5>
                    <div id="imagerie-list" class="row g-2">
                        @foreach($imageries as $imagerie)
                            <div class="col-md-6 imagerie-item">
                                <div class="form-check card card-hover p-2">
                                    <input class="form-check-input ms-0" type="checkbox"
                                           name="imageries[]" value="{{ $imagerie->id }}"
                                           id="imagerie_{{ $imagerie->id }}">
                                    <label class="form-check-label ps-3 w-100" for="imagerie_{{ $imagerie->id }}">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-circle bg-info text-white me-3">
                                                <i class="fas fa-image"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $imagerie->imagerie_name }}</h6>
                                                <small class="text-muted">Code: {{ $imagerie->imagerie_code }}</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary btn-lg px-4">
                        <i class="fas fa-paper-plane me-2"></i> Envoyer la demande
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .card-hover:hover {
        background-color: #f8f9fa;
        transform: translateY(-2px);
        transition: all 0.2s ease;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }

    .icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .form-check-input {
        width: 1.2em;
        height: 1.2em;
        margin-top: 0.2em;
    }

    .form-check-input:checked {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }

    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('imagerie-search');

        searchInput.addEventListener('input', function () {
            const search = this.value.toLowerCase();
            const imagerieItems = document.querySelectorAll('.imagerie-item');

            imagerieItems.forEach(item => {
                const itemText = item.textContent.toLowerCase();
                if (itemText.includes(search)) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
</script>
@endsection
