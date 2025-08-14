<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\User;

class CourtierController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Dashboard principal du courtier
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        if (!$user->isCourtier()) {
            abort(403, 'Accès réservé aux courtiers');
        }

        $myProperties = Property::where('user_id', $user->id)
            ->with('images')
            ->latest()
            ->take(10)
            ->get();

        $stats = [
            'total_properties' => Property::where('user_id', $user->id)->count(),
            'sold_properties' => Property::where('user_id', $user->id)->where('status', 'vendu')->count(),
            'rented_properties' => Property::where('user_id', $user->id)->where('status', 'loue')->count(),
            'available_properties' => Property::where('user_id', $user->id)->where('status', 'disponible')->count(),
        ];

        return view('courtier.dashboard', compact('myProperties', 'stats'));
    }

    /**
     * Liste de toutes les propriétés du courtier
     */
    public function properties(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isCourtier()) {
            abort(403, 'Accès réservé aux courtiers');
        }

        $query = Property::where('user_id', $user->id)->with('images');

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('city', 'like', '%' . $request->search . '%');
            });
        }

        $properties = $query->latest()->paginate(12);
        $properties->appends($request->all());

        $stats = [
            'total' => Property::where('user_id', $user->id)->count(),
            'disponible' => Property::where('user_id', $user->id)->where('status', 'disponible')->count(),
            'vendu' => Property::where('user_id', $user->id)->where('status', 'vendu')->count(),
            'loue' => Property::where('user_id', $user->id)->where('status', 'loue')->count(),
            'draft' => Property::where('user_id', $user->id)->where('status', 'draft')->count(),
        ];

        return view('courtier.properties.index', compact('properties', 'stats'));
    }

    /**
     * Afficher le formulaire de création d'une propriété
     */
    public function createProperty()
    {
        $user = Auth::user();
        
        if (!$user->isCourtier()) {
            abort(403, 'Accès réservé aux courtiers');
        }

        return view('courtier.properties.create');
    }

    /**
     * Enregistrer une nouvelle propriété
     */
    public function storeProperty(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isCourtier()) {
            abort(403, 'Accès réservé aux courtiers');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:appartement,maison,terrain,commercial',
            'transaction_type' => 'required|in:vente,location',
            'price' => 'required|numeric|min:0',
            'surface_area' => 'required|numeric|min:0',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'year_built' => 'nullable|integer|min:1800|max:' . date('Y'),
            'garage' => 'boolean',
            'garden' => 'boolean',
            'images.*' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:5120',
            'status' => 'required|in:draft,disponible',
        ]);

        $property = Property::create([
            'user_id' => $user->id,
            'title' => $request->title,
            'type' => $request->type,
            'transaction_type' => $request->transaction_type,
            'price' => $request->price,
            'surface_area' => $request->surface_area,
            'bedrooms' => $request->bedrooms ?? 0,
            'bathrooms' => $request->bathrooms ?? 0,
            'description' => $request->description,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'year_built' => $request->year_built,
            'garage' => $request->boolean('garage'),
            'garden' => $request->boolean('garden'),
            'status' => $request->status,
            'views' => 0,
        ]);

        // Gestion des images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path,
                ]);
            }
        }

        $message = $request->status === 'disponible' 
            ? 'Propriété créée et publiée avec succès' 
            : 'Propriété sauvegardée en brouillon';

        return redirect()->route('courtier.properties.show', $property)
            ->with('success', $message);
    }

    /**
     * Afficher une propriété spécifique
     */
    public function showProperty(Property $property)
    {
        $user = Auth::user();
        
        if (!$user->isCourtier() || $property->user_id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }

        $property->load('images');

        return view('courtier.properties.show', compact('property'));
    }

    /**
     * Afficher le formulaire d'édition d'une propriété
     */
    public function editProperty(Property $property)
    {
        $user = Auth::user();
        
        if (!$user->isCourtier() || $property->user_id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }

        $property->load('images');

        return view('courtier.properties.edit', compact('property'));
    }

    /**
     * Mettre à jour une propriété
     */
    public function updateProperty(Request $request, Property $property)
    {
        $user = Auth::user();
        
        if (!$user->isCourtier() || $property->user_id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:appartement,maison,terrain,commercial',
            'transaction_type' => 'required|in:vente,location',
            'price' => 'required|numeric|min:0',
            'surface_area' => 'required|numeric|min:0',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'year_built' => 'nullable|integer|min:1800|max:' . date('Y'),
            'garage' => 'boolean',
            'garden' => 'boolean',
            'images.*' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:5120',
            'status' => 'required|in:draft,disponible,sous_offre,vendu,loue',
        ]);

        $property->update([
            'title' => $request->title,
            'type' => $request->type,
            'transaction_type' => $request->transaction_type,
            'price' => $request->price,
            'surface_area' => $request->surface_area,
            'bedrooms' => $request->bedrooms ?? 0,
            'bathrooms' => $request->bathrooms ?? 0,
            'description' => $request->description,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'year_built' => $request->year_built,
            'garage' => $request->boolean('garage'),
            'garden' => $request->boolean('garden'),
            'status' => $request->status,
        ]);

        // Gestion des nouvelles images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path,
                ]);
            }
        }

        // Gestion de l'action de redirection
        $message = 'Propriété mise à jour avec succès';
        
        if ($request->input('action') === 'save_and_view') {
            return redirect()->route('courtier.properties.show', $property)
                ->with('success', $message);
        }

        return redirect()->route('courtier.properties.edit', $property)
            ->with('success', $message);
    }

    /**
     * Supprimer une propriété
     */
    public function destroyProperty(Property $property)
    {
        $user = Auth::user();
        
        if (!$user->isCourtier() || $property->user_id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }

        // Supprimer les images du stockage
        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $property->delete();

        return redirect()->route('courtier.properties.index')
            ->with('success', 'Propriété supprimée avec succès');
    }

    /**
     * Supprimer une image d'une propriété
     */
    public function deletePropertyImage(Property $property, PropertyImage $image)
    {
        $user = Auth::user();
        
        if (!$user->isCourtier() || $property->user_id !== $user->id || $image->property_id !== $property->id) {
            abort(403, 'Accès non autorisé');
        }

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Profil du courtier
     */
    public function profile()
    {
        $user = Auth::user();
        
        if (!$user->isCourtier()) {
            abort(403, 'Accès réservé aux courtiers');
        }

        $stats = [
            'total_properties' => Property::where('user_id', $user->id)->count(),
            'active_properties' => Property::where('user_id', $user->id)->where('status', 'disponible')->count(),
            'sold_properties' => Property::where('user_id', $user->id)->where('status', 'vendu')->count(),
            'total_views' => Property::where('user_id', $user->id)->sum('views'),
        ];

        return view('courtier.profile.show', compact('user', 'stats'));
    }

    /**
     * Mettre à jour le profil du courtier
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isCourtier()) {
            abort(403, 'Accès réservé aux courtiers');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'license_number' => 'nullable|string|max:50',
            'bio' => 'nullable|string|max:1000',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'license_number' => $request->license_number,
            'bio' => $request->bio,
        ]);

        return redirect()->route('courtier.profile')->with('success', __('app.profile_updated_success'));
    }

    /**
     * Mettre à jour le mot de passe du courtier
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isCourtier()) {
            abort(403, 'Accès réservé aux courtiers');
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

        return redirect()->route('courtier.profile')->with('success', __('app.password_updated_success'));
    }

    /**
     * Statistiques et rapports
     */
    public function reports()
    {
        $user = Auth::user();
        
        if (!$user->isCourtier()) {
            abort(403, 'Accès réservé aux courtiers');
        }

        $monthlyStats = Property::where('user_id', $user->id)
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as count')
            ->groupBy('month', 'year')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->take(12)
            ->get();

        $statusStats = Property::where('user_id', $user->id)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        $typeStats = Property::where('user_id', $user->id)
            ->selectRaw('type, COUNT(*) as count, AVG(price) as avg_price')
            ->groupBy('type')
            ->get();

        return view('courtier.reports', compact('monthlyStats', 'statusStats', 'typeStats'));
    }

    /**
     * Mettre à jour le statut d'une propriété
     */
    public function updatePropertyStatus(Request $request, Property $property)
    {
        $user = Auth::user();
        
        if (!$user->isCourtier() || $property->user_id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }

        $request->validate([
            'status' => 'required|in:draft,disponible,vendu,loue'
        ]);

        $property->update([
            'status' => $request->status
        ]);

        $statusMessages = [
            'draft' => 'Propriété mise en brouillon',
            'disponible' => 'Propriété publiée avec succès',
            'vendu' => 'Propriété marquée comme vendue',
            'loue' => 'Propriété marquée comme louée'
        ];

        return redirect()->route('courtier.properties.show', $property)
            ->with('success', $statusMessages[$request->status]);
    }
}
