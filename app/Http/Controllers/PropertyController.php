<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Property;
use App\Models\PropertyImage;

class PropertyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Property::with(['images', 'user'])
            ->where('status', 'disponible');

        // Filtres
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

        $properties = $query->latest()->paginate(12);

        return view('properties.index', compact('properties'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        
        if (!$user->isCourtier() && !$user->isAdmin()) {
            abort(403, 'Seuls les courtiers peuvent créer des annonces');
        }

        return view('properties.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isCourtier() && !$user->isAdmin()) {
            abort(403, 'Seuls les courtiers peuvent créer des annonces');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:appartement,maison,terrain,commercial',
            'transaction_type' => 'required|in:vente,location',
            'price' => 'required|numeric|min:0',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'surface_area' => 'required|numeric|min:0',
            'land_area' => 'nullable|numeric|min:0',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $property = Property::create([
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'transaction_type' => $request->transaction_type,
            'price' => $request->price,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'bedrooms' => $request->bedrooms,
            'bathrooms' => $request->bathrooms,
            'surface_area' => $request->surface_area,
            'land_area' => $request->land_area,
            'user_id' => $user->id,
        ]);

        // Gestion des images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('properties', 'public');
                
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path,
                    'is_main' => $index === 0,
                    'order' => $index,
                ]);
            }
        }

        return redirect()->route('properties.show', $property)
            ->with('success', 'Propriété créée avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $property = Property::with(['images', 'user'])->findOrFail($id);
        
        // Incrémenter les vues
        $property->incrementViews();
        
        // Propriétés similaires
        $similarProperties = Property::where('id', '!=', $property->id)
            ->where('type', $property->type)
            ->where('city', $property->city)
            ->where('status', 'disponible')
            ->with('images')
            ->take(3)
            ->get();

        return view('properties.show', compact('property', 'similarProperties'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $property = Property::findOrFail($id);
        $user = Auth::user();
        
        if (!$user->isAdmin() && $property->user_id !== $user->id) {
            abort(403, 'Vous ne pouvez modifier que vos propres propriétés');
        }

        return view('properties.edit', compact('property'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $property = Property::findOrFail($id);
        $user = Auth::user();
        
        if (!$user->isAdmin() && $property->user_id !== $user->id) {
            abort(403, 'Vous ne pouvez modifier que vos propres propriétés');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:appartement,maison,terrain,commercial',
            'transaction_type' => 'required|in:vente,location',
            'price' => 'required|numeric|min:0',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'surface_area' => 'required|numeric|min:0',
            'land_area' => 'nullable|numeric|min:0',
            'status' => 'required|in:disponible,sous_offre,vendu,loue',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $property->update($request->except(['images']));

        // Gestion des nouvelles images
        if ($request->hasFile('images')) {
            $lastOrder = $property->images()->max('order') ?? -1;
            
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('properties', 'public');
                
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path,
                    'is_main' => false,
                    'order' => $lastOrder + $index + 1,
                ]);
            }
        }

        return redirect()->route('properties.show', $property)
            ->with('success', 'Propriété mise à jour avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $property = Property::findOrFail($id);
        $user = Auth::user();
        
        if (!$user->isAdmin() && $property->user_id !== $user->id) {
            abort(403, 'Vous ne pouvez supprimer que vos propres propriétés');
        }

        // Supprimer les images du stockage
        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $property->delete();

        return redirect()->route('properties.index')
            ->with('success', 'Propriété supprimée avec succès!');
    }

    public function deleteImage(Request $request, $propertyId, $imageId)
    {
        $property = Property::findOrFail($propertyId);
        $user = Auth::user();
        
        if (!$user->isAdmin() && $property->user_id !== $user->id) {
            abort(403, 'Vous ne pouvez modifier que vos propres propriétés');
        }

        $image = PropertyImage::where('id', $imageId)
            ->where('property_id', $propertyId)
            ->firstOrFail();

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return response()->json(['success' => true]);
    }
}
