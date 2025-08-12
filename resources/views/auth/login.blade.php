@extends('layouts.app')

@section('title', __('app.login') . ' - ImmoPlus')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        {{ __('app.login') }}
                        @if($role)
                            - {{ ucfirst($role) }}
                        @endif
                    </h4>
                </div>
                
                <!-- Identifiants de test -->
                <div class="card-body bg-light border-bottom">
                    <div class="alert alert-info mb-0">
                        <h6 class="alert-heading">
                            <i class="fas fa-info-circle me-2"></i>{{ __('app.test_accounts_available') }}
                        </h6>
                        <div class="row">
                            <div class="col-md-4">
                                <strong>👤 {{ __('app.client') }} :</strong><br>
                                <small class="text-muted">
                                    📧 client@test.com<br>
                                    🔑 password
                                </small>
                            </div>
                            <div class="col-md-4">
                                <strong>🏢 {{ __('app.courtier') }} :</strong><br>
                                <small class="text-muted">
                                    📧 courtier@test.com<br>
                                    🔑 password
                                </small>
                            </div>
                            <div class="col-md-4">
                                <strong>⚡ {{ __('app.admin') }} :</strong><br>
                                <small class="text-muted">
                                    📧 admin@test.com<br>
                                    🔑 password
                                </small>
                            </div>
                        </div>
                        <hr class="my-2">
                        <small class="text-muted">
                            <i class="fas fa-mouse-pointer me-1"></i>
                            {{ __('app.click_to_copy_credentials') }}
                        </small>
                    </div>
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

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('app.email') }}</label>
                            <div class="input-group">
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required 
                                       autofocus>
                                <div class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </div>
                            </div>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Mot de passe -->
                        <div class="mb-3">
                            <label for="password" class="form-label">{{ __('app.password') }}</label>
                            <div class="input-group">
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       required>
                                <div class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </div>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Boutons de remplissage rapide -->
                        <div class="mb-3">
                            <label class="form-label">{{ __('app.quick_fill') }} :</label>
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="button" 
                                        class="btn btn-outline-primary btn-sm"
                                        onclick="fillLogin('client@test.com', 'password')">
                                    👤 {{ __('app.client') }}
                                </button>
                                <button type="button" 
                                        class="btn btn-outline-success btn-sm"
                                        onclick="fillLogin('courtier@test.com', 'password')">
                                    🏢 {{ __('app.courtier') }}
                                </button>
                                <button type="button" 
                                        class="btn btn-outline-danger btn-sm"
                                        onclick="fillLogin('admin@test.com', 'password')">
                                    ⚡ {{ __('app.admin') }}
                                </button>
                            </div>
                        </div>

                        <!-- Se souvenir de moi -->
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                {{ __('app.remember_me') }}
                            </label>
                        </div>

                        <!-- Bouton de connexion -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>{{ __('app.sign_in') }}
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <!-- Liens vers autres espaces -->
                    @if(!$role || $role !== 'client')
                        <div class="text-center mb-2">
                            <a href="{{ route('login', 'client') }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-user me-1"></i>{{ __('app.client_space') }}
                            </a>
                        </div>
                    @endif

                    @if(!$role || $role !== 'courtier')
                        <div class="text-center mb-2">
                            <a href="{{ route('login', 'courtier') }}" class="btn btn-outline-success btn-sm">
                                <i class="fas fa-user-tie me-1"></i>{{ __('app.courtier_space') }}
                            </a>
                        </div>
                    @endif

                    @if(!$role || $role !== 'admin')
                        <div class="text-center mb-2">
                            <a href="{{ route('login', 'admin') }}" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-user-shield me-1"></i>{{ __('app.admin_space') }}
                            </a>
                        </div>
                    @endif

                    <hr class="my-4">

                    <!-- Lien vers inscription -->
                    <div class="text-center">
                        <p class="mb-2">{{ __('app.no_account_yet') }}</p>
                        @if($role && in_array($role, ['client', 'courtier']))
                            <a href="{{ route('register', $role) }}" class="btn btn-link">
                                {{ __('app.register_as') }} {{ $role }}
                            </a>
                        @else
                            <a href="{{ route('register', 'client') }}" class="btn btn-link">
                                {{ __('app.register') }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function fillLogin(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
    
    // Animation visuelle pour montrer que les champs sont remplis
    const emailField = document.getElementById('email');
    const passwordField = document.getElementById('password');
    
    emailField.style.background = '#e8f5e8';
    passwordField.style.background = '#e8f5e8';
    
    setTimeout(() => {
        emailField.style.background = '';
        passwordField.style.background = '';
    }, 1000);
    
    // Focus sur le bouton de connexion
    document.querySelector('button[type="submit"]').focus();
}

// Copier dans le presse-papier au clic sur les identifiants
document.addEventListener('DOMContentLoaded', function() {
    const testAccounts = [
        { email: 'client@test.com', role: 'Client' },
        { email: 'courtier@test.com', role: 'Courtier' },
        { email: 'admin@test.com', role: 'Admin' }
    ];
    
    // Ajouter des événements de clic pour copier
    document.querySelectorAll('.alert-info small').forEach((element, index) => {
        if (element.textContent.includes('@')) {
            element.style.cursor = 'pointer';
            element.onclick = function() {
                const account = testAccounts[Math.floor(index/2)];
                if (account) {
                    fillLogin(account.email, 'password');
                    
                    // Notification
                    const toast = document.createElement('div');
                    toast.className = 'toast-notification';
                    toast.innerHTML = `✅ Identifiants ${account.role} remplis automatiquement`;
                    toast.style.cssText = `
                        position: fixed;
                        top: 20px;
                        right: 20px;
                        background: #28a745;
                        color: white;
                        padding: 10px 20px;
                        border-radius: 5px;
                        z-index: 9999;
                        animation: slideIn 0.3s ease;
                    `;
                    document.body.appendChild(toast);
                    
                    setTimeout(() => {
                        toast.remove();
                    }, 2000);
                }
            };
        }
    });
});
</script>

@endsection
