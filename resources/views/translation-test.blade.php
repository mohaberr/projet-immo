@extends('layouts.app')

@section('title', 'Test de traduction')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1>Test de traduction</h1>
            
            <div class="alert alert-info">
                <h5>Informations de debug :</h5>
                <p><strong>Locale actuelle :</strong> {{ app()->getLocale() }}</p>
                <p><strong>Session locale :</strong> {{ session('locale', 'non définie') }}</p>
                <p><strong>Config locale :</strong> {{ config('app.locale') }}</p>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Tests de traduction</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Clé</th>
                                <th>Résultat</th>
                                <th>Fallback</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>app.home</td>
                                <td><strong>{{ __('app.home') }}</strong></td>
                                <td>{{ __('app.home') ?? 'Accueil' }}</td>
                            </tr>
                            <tr>
                                <td>app.properties</td>
                                <td><strong>{{ __('app.properties') }}</strong></td>
                                <td>{{ __('app.properties') ?? 'Propriétés' }}</td>
                            </tr>
                            <tr>
                                <td>app.login</td>
                                <td><strong>{{ __('app.login') }}</strong></td>
                                <td>{{ __('app.login') ?? 'Connexion' }}</td>
                            </tr>
                            <tr>
                                <td>app.language</td>
                                <td><strong>{{ __('app.language') }}</strong></td>
                                <td>{{ __('app.language') ?? 'Langue' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                <h5>Sélecteur de langue de test :</h5>
                <div class="btn-group">
                    <a href="{{ route('language.switch', 'fr') }}" class="btn btn-primary">🇫🇷 Français</a>
                    <a href="{{ route('language.switch', 'en') }}" class="btn btn-success">🇬🇧 English</a>
                    <a href="{{ route('language.switch', 'ar') }}" class="btn btn-warning">🇸🇦 العربية</a>
                    <a href="{{ route('language.switch', 'es') }}" class="btn btn-info">🇪🇸 Español</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
