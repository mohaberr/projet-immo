@extends('layouts.app')

@section('title', __('app.register') . ' - ImmoPlus')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-user-plus me-2"></i>
                        {{ __('app.register') }}
                        @if($role)
                            - {{ ucfirst($role) }}
                        @endif
                    </h4>
                </div>
                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <!-- Nom -->
                        <div class="mb-3">
                            <label for="name" class="form-label">{{ __('app.full_name') }}</label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required 
                                   autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('app.email_address') }}</label>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Téléphone -->
                        <div class="mb-3">
                            <label for="phone" class="form-label">{{ __('app.phone') }}</label>
                            <input type="tel" 
                                   class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Rôle -->
                        <div class="mb-3">
                            <label for="role" class="form-label">Type de compte</label>
                            <select class="form-select @error('role') is-invalid @enderror" 
                                    id="role" 
                                    name="role" 
                                    required>
                                <option value="">Choisir un type de compte</option>
                                <option value="client" {{ old('role', $role) === 'client' ? 'selected' : '' }}>
                                    Client - Chercher un bien
                                </option>
                                <option value="courtier" {{ old('role', $role) === 'courtier' ? 'selected' : '' }}>
                                    Courtier - Publier des biens
                                </option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Numéro de licence (pour courtiers) -->
                        <div class="mb-3" id="license_number_group" style="display: none;">
                            <label for="license_number" class="form-label">Numéro de licence professionnelle</label>
                            <input type="text" 
                                   class="form-control @error('license_number') is-invalid @enderror" 
                                   id="license_number" 
                                   name="license_number" 
                                   value="{{ old('license_number') }}">
                            @error('license_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Requis pour les courtiers immobiliers</div>
                        </div>

                        <!-- Mot de passe -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirmation du mot de passe -->
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                            <input type="password" 
                                   class="form-control" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   required>
                        </div>

                        <!-- Bouton d'inscription -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>S'inscrire
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <!-- Lien vers connexion -->
                    <div class="text-center">
                        <p class="mb-2">Déjà un compte ?</p>
                        @if($role)
                            <a href="{{ route('login', $role) }}" class="btn btn-link">
                                Se connecter
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-link">
                                Se connecter
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role');
    const licenseGroup = document.getElementById('license_number_group');
    const licenseInput = document.getElementById('license_number');
    
    function toggleLicenseField() {
        if (roleSelect.value === 'courtier') {
            licenseGroup.style.display = 'block';
            licenseInput.required = true;
        } else {
            licenseGroup.style.display = 'none';
            licenseInput.required = false;
        }
    }
    
    // Initial check
    toggleLicenseField();
    
    // Listen for changes
    roleSelect.addEventListener('change', toggleLicenseField);
});
</script>
@endpush
@endsection
