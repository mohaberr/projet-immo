<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EstimationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Afficher le formulaire de demande d'estimation
     */
    public function create()
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        return view('client.estimation.create');
    }

    /**
     * Enregistrer une demande d'estimation
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        $request->validate([
            'property_type' => 'required|in:appartement,maison,terrain,commercial',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'surface_area' => 'required|numeric|min:1',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'construction_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'condition' => 'required|in:excellent,good,average,needs_work',
            'description' => 'nullable|string|max:1000',
            'contact_phone' => 'nullable|string|max:20',
            'preferred_contact_time' => 'nullable|in:morning,afternoon,evening',
        ]);

        // Ici, on pourrait sauvegarder dans une table 'estimations'
        // Pour l'instant, on simule avec un message de succès
        
        return redirect()->route('client.estimation.success')
            ->with('success', __('app.estimation_request_sent'));
    }

    /**
     * Afficher la page de confirmation
     */
    public function success()
    {
        return view('client.estimation.success');
    }

    /**
     * Afficher la liste des demandes d'estimation du client
     */
    public function index()
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        // Ici, on récupérerait les estimations du client depuis la base de données
        // Pour l'instant, on simule avec des données fictives
        $estimations = collect([
            (object) [
                'id' => 1,
                'property_type' => 'appartement',
                'address' => '123 Rue de la Paix',
                'city' => 'Paris',
                'surface_area' => 75,
                'status' => 'pending',
                'created_at' => now()->subDays(2),
                'estimated_value' => null
            ],
            (object) [
                'id' => 2,
                'property_type' => 'maison',
                'address' => '456 Avenue des Champs',
                'city' => 'Lyon',
                'surface_area' => 120,
                'status' => 'completed',
                'created_at' => now()->subDays(7),
                'estimated_value' => '450000'
            ]
        ]);

        return view('client.estimation.index', compact('estimations'));
    }

    /**
     * Afficher les détails d'une estimation
     */
    public function show($id)
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès réservé aux clients');
        }

        // Simulation d'une estimation
        $estimation = (object) [
            'id' => $id,
            'property_type' => 'appartement',
            'address' => '123 Rue de la Paix',
            'city' => 'Paris',
            'surface_area' => 75,
            'bedrooms' => 3,
            'bathrooms' => 1,
            'condition' => 'good',
            'status' => 'completed',
            'created_at' => now()->subDays(7),
            'estimated_value' => '320000',
            'estimated_min' => '300000',
            'estimated_max' => '340000',
            'expert_notes' => 'Bien situé dans un quartier recherché. L\'état général est bon mais quelques travaux de rafraîchissement seraient bénéfiques.',
            'expert_name' => 'Jean Dupont',
            'expert_phone' => '01 23 45 67 89'
        ];

        return view('client.estimation.show', compact('estimation'));
    }
}
