<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Property;
use App\Models\User;

class ClientController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Afficher les propriétés favorites du client
     */
    public function favorites()
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        // Pour l'instant, on simule avec les dernières propriétés disponibles
        // Plus tard, on peut ajouter une table pivot pour les favoris
        $favorites = Property::where('status', 'disponible')
            ->with(['images', 'user'])
            ->latest()
            ->paginate(12);

        return view('client.favorites', compact('favorites'));
    }

    /**
     * Rechercher des propriétés avec filtres avancés
     */
    public function search(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        $query = Property::with(['images', 'user'])
            ->where('status', 'disponible');

        // Filtres de recherche
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', '>=', $request->bedrooms);
        }

        if ($request->filled('min_surface')) {
            $query->where('surface_area', '>=', $request->min_surface);
        }

        if ($request->filled('max_surface')) {
            $query->where('surface_area', '<=', $request->max_surface);
        }

        $properties = $query->latest()->paginate(12);
        $properties->appends($request->all());

        return view('client.search', compact('properties'));
    }

    /**
     * Contacter un courtier pour une propriété
     */
    public function contactBroker(Request $request, $propertyId)
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        $request->validate([
            'message' => 'required|string|max:1000',
            'phone' => 'nullable|string|max:20',
        ]);

        $property = Property::with('user')->findOrFail($propertyId);

        // Ici on pourrait envoyer un email ou stocker le message dans une table
        // Pour l'instant, on simule avec un message de succès
        
        return back()->with('success', __('app.message_sent_success'));
    }

    /**
     * Sauvegarder une propriété en favori
     */
    public function addToFavorites($propertyId)
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        $property = Property::findOrFail($propertyId);

        // Ici on pourrait ajouter la logique de favoris avec une table pivot
        // Pour l'instant, on simule
        
        return response()->json([
            'success' => true,
            'message' => __('app.added_to_favorites')
        ]);
    }

    /**
     * Retirer une propriété des favoris
     */
    public function removeFromFavorites($propertyId)
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        // Ici on pourrait retirer la logique de favoris
        
        return response()->json([
            'success' => true,
            'message' => __('app.removed_from_favorites')
        ]);
    }

    /**
     * Historique des propriétés consultées
     */
    public function viewHistory()
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        // Pour l'instant, on affiche les propriétés populaires
        $viewedProperties = Property::where('status', 'disponible')
            ->with(['images', 'user'])
            ->orderBy('views', 'desc')
            ->paginate(12);

        return view('client.history', compact('viewedProperties'));
    }

    /**
     * Mes demandes de contact
     */
    public function contactRequests()
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        // Ici on afficherait les demandes de contact du client
        $contactRequests = collect(); // Simulation vide pour l'instant

        return view('client.contacts', compact('contactRequests'));
    }

    /**
     * Afficher le profil du client
     */
    public function profile()
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        return view('client.profile.show', compact('user'));
    }

    /**
     * Afficher le formulaire d'édition du profil
     */
    public function editProfile()
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        return view('client.profile.edit', compact('user'));
    }

    /**
     * Mettre à jour le profil du client
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
        ]);

        return redirect()->route('client.profile')->with('success', __('app.profile_updated_success'));
    }

    /**
     * Afficher le formulaire de changement de mot de passe
     */
    public function changePassword()
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        return view('client.profile.change-password', compact('user'));
    }

    /**
     * Mettre à jour le mot de passe du client
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Vérifier le mot de passe actuel
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => __('app.current_password_incorrect')]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('client.profile')->with('success', __('app.password_updated_success'));
    }

    /**
     * Supprimer le compte client
     */
    public function deleteAccount(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        $request->validate([
            'password' => 'required',
        ]);

        // Vérifier le mot de passe
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => __('app.password_incorrect')]);
        }

        // Déconnexion et suppression
        Auth::logout();
        $user->delete();

        return redirect()->route('home')->with('success', __('app.account_deleted_success'));
    }
}
