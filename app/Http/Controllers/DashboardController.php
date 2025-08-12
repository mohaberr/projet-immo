<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Property;
use App\Models\User;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function clientDashboard()
    {
        $user = Auth::user();
        
        if (!$user->isClient()) {
            abort(403, 'Accès non autorisé');
        }

        $favoriteProperties = Property::where('status', 'disponible')
            ->with(['images', 'user'])
            ->take(6)
            ->get();

        return view('dashboards.client', compact('favoriteProperties'));
    }

    public function courtierDashboard()
    {
        $user = Auth::user();
        
        if (!$user->isCourtier()) {
            abort(403, 'Accès non autorisé');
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

        return view('dashboards.courtier', compact('myProperties', 'stats'));
    }

    public function adminDashboard()
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            abort(403, 'Accès non autorisé');
        }

        $recentProperties = Property::with(['images', 'user'])
            ->latest()
            ->take(10)
            ->get();

        $stats = [
            'total_properties' => Property::count(),
            'total_users' => User::count(),
            'total_courtiers' => User::where('role', 'courtier')->count(),
            'total_clients' => User::where('role', 'client')->count(),
            'pending_properties' => Property::where('status', 'disponible')->count(),
        ];

        $topCourtiers = User::where('role', 'courtier')
            ->withCount('properties')
            ->orderBy('properties_count', 'desc')
            ->take(5)
            ->get();

        return view('dashboards.admin', compact('recentProperties', 'stats', 'topCourtiers'));
    }
}
