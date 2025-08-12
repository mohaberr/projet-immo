<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class LanguageController extends Controller
{
    /**
     * Langues supportées
     */
    private $supportedLocales = [
        'fr' => 'Français',
        'en' => 'English',
        'ar' => 'العربية',
        'es' => 'Español',
        'de' => 'Deutsch',
        'nl' => 'Nederlands'
    ];

    /**
     * Changer la langue de l'application
     */
    public function switch(Request $request, $locale)
    {
        // Vérifier si la langue est supportée
        if (!array_key_exists($locale, $this->supportedLocales)) {
            return redirect()->back()->with('error', 'Langue non supportée');
        }

        // Sauvegarder la langue dans la session
        Session::put('locale', $locale);

        return redirect()->back()->with('success', 'Langue changée avec succès');
    }

    /**
     * Obtenir la liste des langues supportées
     */
    public function getSupportedLocales()
    {
        return $this->supportedLocales;
    }
}
