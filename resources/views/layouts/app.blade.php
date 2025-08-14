<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('app.site_title'))</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- CSS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    @if(app()->getLocale() === 'ar')
        <link href="{{ asset('css/rtl.css') }}" rel="stylesheet">
    @endif
    @vite(['resources/css/app.css'])
    
    <style>
        /* Variables CSS pour la cohérence des couleurs */
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --light-bg: #ecf0f1;
            --dark-bg: #34495e;
            --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --shadow-soft: 0 4px 6px rgba(0, 0, 0, 0.07);
            --shadow-medium: 0 8px 25px rgba(0, 0, 0, 0.1);
            --shadow-strong: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        /* Reset et base */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            background: var(--light-bg);
        }

        /* Barre de langue moderne */
        .top-bar {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 0;
            box-shadow: var(--shadow-soft);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
        }

        .top-bar .contact-info {
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .top-bar .contact-info i {
            opacity: 0.8;
        }

        /* Sélecteur de langue stylisé */
        .language-selector {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .language-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.1);
            color: white;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            backdrop-filter: blur(10px);
        }

        .language-btn:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }

        .language-btn.active {
            background: white;
            color: var(--primary-color);
            border-color: white;
            transform: scale(1.1);
        }

        /* Navigation principale moderne */
        .navbar {
            background: white !important;
            box-shadow: var(--shadow-medium);
            border-bottom: 3px solid var(--secondary-color);
            padding: 1rem 0;
            position: fixed;
            top: 56px; /* Hauteur de la barre de langue */
            left: 0;
            right: 0;
            z-index: 1020;
        }

        .navbar-brand {
            color: var(--primary-color) !important;
            font-weight: 700;
            font-size: 1.5rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-nav .nav-link {
            color: var(--primary-color) !important;
            font-weight: 500;
            padding: 0.75rem 1.25rem !important;
            border-radius: 25px;
            transition: all 0.3s ease;
            margin: 0 0.25rem;
        }

        .navbar-nav .nav-link:hover {
            background: var(--gradient-primary);
            color: white !important;
            transform: translateY(-2px);
            box-shadow: var(--shadow-soft);
        }

        .navbar-toggler {
            border: none;
            padding: 0.5rem;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        /* Dropdowns modernes */
        .dropdown-menu {
            border: none;
            box-shadow: var(--shadow-strong);
            border-radius: 15px;
            padding: 1rem;
            margin-top: 10px;
            background: white;
            min-width: 250px;
        }

        .dropdown-menu::before {
            content: '';
            position: absolute;
            top: -8px;
            left: 20px;
            width: 16px;
            height: 16px;
            background: white;
            transform: rotate(45deg);
            box-shadow: -2px -2px 5px rgba(0,0,0,0.1);
        }

        .dropdown-item {
            padding: 0.75rem 1rem;
            border-radius: 10px;
            margin-bottom: 0.25rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .dropdown-item:hover {
            background: var(--gradient-primary);
            color: white;
            transform: translateX(5px);
        }

        .dropdown-item i {
            width: 20px;
            text-align: center;
        }

        /* Badges utilisateur */
        .user-badge {
            background: var(--gradient-secondary) !important;
            border-radius: 15px;
            font-size: 0.75rem;
            padding: 0.25rem 0.75rem;
        }

        /* Alertes modernes */
        .alert {
            border: none;
            border-radius: 15px;
            box-shadow: var(--shadow-soft);
            border-left: 4px solid;
            margin: 1rem 0;
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border-left-color: var(--success-color);
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f1aeb5 100%);
            border-left-color: var(--accent-color);
        }

        /* Footer moderne */
        footer {
            background: var(--dark-bg) !important;
            position: relative;
            overflow: hidden;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
        }

        footer h5, footer h6 {
            color: var(--secondary-color);
            font-weight: 600;
        }

        footer .social-links a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(52, 152, 219, 0.2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            margin-right: 10px;
        }

        footer .social-links a:hover {
            background: var(--secondary-color);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Espacement du contenu principal */
        .main-content {
            margin-top: 150px; /* top-bar (56px) + navbar (~94px) */
            min-height: calc(100vh - 200px);
        }

        /* Responsive amélioré */
        @media (max-width: 768px) {
            .top-bar {
                text-align: center;
                position: relative; /* Pas fixe sur mobile */
            }
            
            .navbar {
                position: relative !important; /* Pas fixe sur mobile */
                top: auto !important;
            }
            
            .top-bar .row > div {
                margin-bottom: 0.5rem;
            }
            
            .language-selector {
                justify-content: center;
            }
            
            .navbar-brand {
                font-size: 1.25rem;
            }
            
            main, .main-content {
                margin-top: 20px !important; /* Normal sur mobile */
            }
        }

        /* Scrollbar personnalisée */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gradient-primary);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-color);
        }
    </style>
    
    @stack('styles')
</head>
<body class="{{ app()->getLocale() === 'ar' ? 'rtl' : '' }}">
    <!-- Barre de langue moderne -->
    <div class="top-bar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="contact-info">
                        <i class="fas fa-phone me-2"></i>01 23 45 67 89
                        <i class="fas fa-envelope ms-4 me-2"></i>contact@immoplus.fr
                        <i class="fas fa-map-marker-alt ms-4 me-2"></i>Paris, France
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex align-items-center justify-content-md-end justify-content-center">
                        <small class="me-3 opacity-75">
                            <i class="fas fa-globe me-2"></i>{{ __('app.language') ?? 'Langue' }}
                        </small>
                        <div class="language-selector">
                            @php
                                $currentLocale = app()->getLocale();
                                $languages = [
                                    'fr' => ['flag' => '🇫🇷', 'name' => 'Français'],
                                    'en' => ['flag' => '🇬🇧', 'name' => 'English'], 
                                    'ar' => ['flag' => '🇸🇦', 'name' => 'العربية'],
                                    'es' => ['flag' => '🇪🇸', 'name' => 'Español'],
                                    'de' => ['flag' => '🇩🇪', 'name' => 'Deutsch'],
                                    'nl' => ['flag' => '🇳🇱', 'name' => 'Nederlands']
                                ];
                            @endphp
                            @foreach($languages as $code => $lang)
                                <a href="{{ route('language.switch', $code) }}" 
                                   class="language-btn {{ $currentLocale === $code ? 'active' : '' }}" 
                                   title="{{ $lang['name'] }}"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="bottom">
                                    {{ $lang['flag'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation moderne -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="fas fa-home me-2"></i>ImmoPlus
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            <i class="fas fa-home me-1"></i>{{ __('app.home') ?? 'Accueil' }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('properties.index') }}">
                            <i class="fas fa-building me-1"></i>{{ __('app.properties') ?? 'Propriétés' }}
                        </a>
                    </li>
                    @auth
                        @if(auth()->user()->isCourtier() || auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('properties.create') }}">
                                    <i class="fas fa-plus-circle me-1"></i>{{ __('app.add_property') ?? 'Ajouter' }}
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>
                
                <ul class="navbar-nav">
                    @guest
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i>{{ __('app.login') ?? 'Connexion' }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('login.client') }}">
                                    <i class="fas fa-user-circle me-2"></i>{{ __('app.client_space') ?? 'Espace Client' }}
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('login.courtier') }}">
                                    <i class="fas fa-user-tie me-2"></i>{{ __('app.courtier_space') ?? 'Espace Courtier' }}
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('login.admin') }}">
                                    <i class="fas fa-user-shield me-2"></i>{{ __('app.admin_space') ?? 'Espace Admin' }}
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('register', 'client') }}">
                                    <i class="fas fa-user-plus me-2"></i>{{ __('app.register') ?? 'S\'inscrire' }}
                                </a></li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                <div class="me-2">
                                    <i class="fas fa-user-circle me-1"></i>{{ auth()->user()->name }}
                                </div>
                                <span class="user-badge">{{ ucfirst(auth()->user()->role) }}</span>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">
                                    <i class="fas fa-tachometer-alt me-2"></i>{{ __('app.dashboard') ?? 'Tableau de bord' }}
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline w-100">
                                        @csrf
                                        <button type="submit" class="dropdown-item w-100 text-start">
                                            <i class="fas fa-sign-out-alt me-2"></i>{{ __('app.logout') ?? 'Déconnexion' }}
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="main-content fade-in-up">>
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <!-- Footer moderne -->
    <footer class="text-light py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5><i class="fas fa-home me-2"></i>ImmoPlus</h5>
                    <p class="opacity-75">{{ __('app.footer_description') ?? 'Votre partenaire de confiance pour tous vos projets immobiliers depuis 2025.' }}</p>
                    <div class="social-links">
                        <a href="#" class="text-light" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-light" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-light" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-light" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-2 mb-4">
                    <h6>{{ __('app.services') ?? 'Services' }}</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">{{ __('app.sale') ?? 'Vente' }}</a></li>
                        <li><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">{{ __('app.rental') ?? 'Location' }}</a></li>
                        <li><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">{{ __('app.estimation') ?? 'Estimation' }}</a></li>
                        <li><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">{{ __('app.advice') ?? 'Conseil' }}</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 mb-4">
                    <h6>{{ __('app.spaces') ?? 'Espaces' }}</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('login.client') }}" class="text-light text-decoration-none opacity-75 hover-opacity-100">{{ __('app.client_space') ?? 'Espace Client' }}</a></li>
                        <li><a href="{{ route('login.courtier') }}" class="text-light text-decoration-none opacity-75 hover-opacity-100">{{ __('app.courtier_space') ?? 'Espace Courtier' }}</a></li>
                        <li><a href="{{ route('login.admin') }}" class="text-light text-decoration-none opacity-75 hover-opacity-100">{{ __('app.admin_space') ?? 'Espace Admin' }}</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h6>{{ __('app.contact') ?? 'Contact' }}</h6>
                    <p class="opacity-75">
                        <i class="fas fa-map-marker-alt me-2"></i>123 Rue de l'Immobilier, 75001 Paris
                    </p>
                    <p class="opacity-75">
                        <i class="fas fa-phone me-2"></i>01 23 45 67 89
                    </p>
                    <p class="opacity-75">
                        <i class="fas fa-envelope me-2"></i>contact@immoplus.fr
                    </p>
                    <p class="opacity-75">
                        <i class="fas fa-clock me-2"></i>{{ __('app.hours') ?? 'Lun-Ven: 9h-18h' }}
                    </p>
                </div>
            </div>
            <hr class="my-4 opacity-25">
            <div class="text-center">
                <p class="mb-0 opacity-75">
                    &copy; 2025 ImmoPlus. {{ __('app.all_rights_reserved') ?? 'Tous droits réservés.' }}
                    <span class="mx-2">|</span>
                    <a href="#" class="text-light text-decoration-none">{{ __('app.privacy') ?? 'Confidentialité' }}</a>
                    <span class="mx-2">|</span>
                    <a href="#" class="text-light text-decoration-none">{{ __('app.terms') ?? 'Conditions' }}</a>
                </p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @vite(['resources/js/app.js'])
    
    <script>
        // Initialisation des tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Animation smooth pour les liens internes
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
