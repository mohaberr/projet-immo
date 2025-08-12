@php
$supportedLocales = [
    'fr' => ['name' => 'Français', 'flag' => '🇫🇷'],
    'en' => ['name' => 'English', 'flag' => '🇬🇧'],
    'ar' => ['name' => 'العربية', 'flag' => '🇸🇦'],
    'es' => ['name' => 'Español', 'flag' => '🇪🇸'],
    'de' => ['name' => 'Deutsch', 'flag' => '🇩🇪'],
    'nl' => ['name' => 'Nederlands', 'flag' => '🇳🇱']
];
$currentLocale = app()->getLocale();
@endphp

<div class="dropdown">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="me-1">{{ $supportedLocales[$currentLocale]['flag'] }}</span>
        {{ $supportedLocales[$currentLocale]['name'] }}
    </a>
    <ul class="dropdown-menu">
        @foreach($supportedLocales as $locale => $data)
            <li>
                <a class="dropdown-item {{ $currentLocale === $locale ? 'active' : '' }}" 
                   href="{{ route('language.switch', $locale) }}">
                    <span class="me-2">{{ $data['flag'] }}</span>
                    {{ $data['name'] }}
                    @if($currentLocale === $locale)
                        <i class="fas fa-check ms-2 text-success"></i>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
</div>
