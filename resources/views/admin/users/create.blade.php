@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card glass-card border-0">
                <div class="card-header bg-transparent border-0 pt-4">
                    <h2 class="text-center text-gradient-primary">
                        <i class="fas fa-user-plus me-2"></i> Nouvel Utilisateur
                    </h2>
                    <p class="text-center text-muted">Remplissez les informations pour créer un nouveau compte</p>
                </div>

                <div class="card-body px-5 pb-5">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('users.store') }}" method="POST" class="needs-validation" novalidate>
                        @csrf

                        <div class="row">
                            <!-- Name Field -->
                            <div class="col-md-6 mb-4">
                                <div class="form-floating">
                                    <input type="text" name="name" id="name" class="form-control"
                                           placeholder="Nom complet" required>
                                    <label for="name"><i class="fas fa-user me-2"></i>Nom complet</label>
                                    <div class="invalid-feedback">
                                        Veuillez entrer le nom complet.
                                    </div>
                                </div>
                            </div>

                            <!-- Username Field -->
                            <div class="col-md-6 mb-4">
                                <div class="form-floating">
                                    <input type="text" name="username" id="username" class="form-control"
                                           placeholder="Nom d'utilisateur" required>
                                    <label for="username"><i class="fas fa-at me-2"></i>Nom d'utilisateur</label>
                                    <div class="invalid-feedback">
                                        Veuillez entrer un nom d'utilisateur.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Password Fields -->
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="form-floating position-relative">
                                    <input type="password" name="password" id="password" class="form-control"
                                           placeholder="Mot de passe" required minlength="8">
                                    <label for="password"><i class="fas fa-key me-2"></i>Mot de passe</label>
                                    <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                    <div class="invalid-feedback">
                                        Le mot de passe doit contenir au moins 8 caractères.
                                    </div>
                                    <div class="password-strength mt-2">
                                        <div class="progress" style="height: 5px;">
                                            <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                        </div>
                                        <small class="text-muted">Force du mot de passe</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="form-floating position-relative">
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                           class="form-control" placeholder="Confirmer mot de passe" required>
                                    <label for="password_confirmation"><i class="fas fa-key me-2"></i>Confirmation</label>
                                    <span toggle="#password_confirmation" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                    <div class="invalid-feedback">
                                        Les mots de passe doivent correspondre.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Service Selection -->
                        <div class="mb-4">
                            <div class="form-floating">
                                <select name="service_id" id="service_id" class="form-select" required>
                                    <option value="" selected disabled>-- Sélectionner un service --</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}">{{ $service->service_ar }}</option>
                                    @endforeach
                                </select>
                                <label for="service_id"><i class="fas fa-building me-2"></i>Service</label>
                                <div class="invalid-feedback">
                                    Veuillez sélectionner un service.
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="form-floating">
                                <select name="role" id="role" class="form-select" required>
                                    <option value="" selected disabled>-- Sélectionner un rôle --</option>
                                    <option value="doctor">Médecin</option>
                                    <option value="user">Utilisateur</option>
                                    <option value="pharmacy">Pharmacie</option>
                                    <option value="secretaire">Secrétaire</option>
                                </select>
                                <label for="role"><i class="fas fa-user me-2"></i>Rôle</label>
                                <div class="invalid-feedback">
                                    Veuillez sélectionner un rôle.
                                </div>
                            </div>
                        </div>
                        <!-- Submit Button -->
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow">
                                <i class="fas fa-user-plus me-2"></i> Créer l'utilisateur
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
        transition: all 0.3s ease;
    }

    .glass-card:hover {
        box-shadow: 0 8px 32px rgba(31, 38, 135, 0.25);
    }

    .text-gradient-primary {
        background: linear-gradient(to right, #4e73df, #224abe);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        font-weight: 600;
    }

    .field-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        cursor: pointer;
        z-index: 2;
    }

    .form-control, .form-select {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
    }

    .form-floating>label {
        padding: 0.8rem 1rem;
    }

    .btn-primary {
        background: linear-gradient(to right, #4e73df, #224abe);
        border: none;
        padding: 12px;
        font-weight: 500;
    }

    .btn-primary:hover {
        background: linear-gradient(to right, #3b5bdb, #1a3ab5);
    }
</style>

<script>
    // Password visibility toggle
    $(document).on('click', '.toggle-password', function() {
        $(this).toggleClass('fa-eye fa-eye-slash');
        var input = $($(this).attr('toggle'));
        input.attr('type', input.attr('type') === 'password' ? 'text' : 'password');
    });

    // Password strength indicator
    $('#password').on('input', function() {
        var strength = 0;
        var password = $(this).val();

        if (password.length > 0) strength += 1;
        if (password.length >= 8) strength += 1;
        if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength += 1;
        if (password.match(/[0-9]/)) strength += 1;
        if (password.match(/[^a-zA-Z0-9]/)) strength += 1;

        var width = (strength / 5) * 100;
        var color = 'bg-danger';

        if (strength > 2) color = 'bg-warning';
        if (strength > 3) color = 'bg-success';

        $('.password-strength .progress-bar').css('width', width + '%').addClass(color);
    });

    // Form validation
    (function() {
        'use strict';
        var forms = document.querySelectorAll('.needs-validation');

        Array.prototype.slice.call(forms).forEach(function(form) {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                // Check if passwords match
                var password = document.getElementById('password');
                var confirmPassword = document.getElementById('password_confirmation');

                if (password.value !== confirmPassword.value) {
                    confirmPassword.setCustomValidity("Les mots de passe ne correspondent pas");
                } else {
                    confirmPassword.setCustomValidity("");
                }

                form.classList.add('was-validated');
            }, false);
        });
    })();
</script>

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@endsection
