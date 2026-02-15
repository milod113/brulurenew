<div class="card-header bg-white d-flex justify-content-between align-items-center">
    <h3 class="mb-0 text-primary">
        <i class="fas fa-file-medical me-2"></i>
        {{ $observation->titre_observation }}
    </h3>
    <div class="text-muted">
        <i class="far fa-calendar-alt me-1"></i>
        {{ $observation->datetime }} <!-- Make sure datetime is a Carbon instance -->
    </div>
</div>
<div class="card-body">
    <div class="observation-content p-3 bg-light rounded">
        {!! nl2br(e($observation->observation)) !!}
    </div>

    <div class="mt-4 pt-3 border-top">
        <p class="text-muted mb-2">
            <i class="fas fa-user-md me-1"></i>
            <strong>Médecin:</strong> {{ $observation->user->name }}
        </p>
        <p class="text-muted mb-0">
            <i class="fas fa-clock me-1"></i>
            <strong>Créé le:</strong> {{ $observation->created_at }}
            @if($observation->created_at != $observation->updated_at)
            | <strong>Modifié le:</strong> {{ $observation->updated_at }}
            @endif
        </p>
    </div>
</div>
