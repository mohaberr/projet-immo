<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProperties = Property::where('is_featured', true)
            ->where('status', 'disponible')
            ->with(['images', 'user'])
            ->take(6)
            ->get();

        $recentProperties = Property::where('status', 'disponible')
            ->with(['images', 'user'])
            ->latest()
            ->take(8)
            ->get();

        $stats = [
            'total_properties' => Property::where('status', 'disponible')->count(),
            'total_sales' => Property::where('status', 'vendu')->count(),
            'total_rentals' => Property::where('status', 'loue')->count(),
        ];

        return view('welcome', compact('featuredProperties', 'recentProperties', 'stats'));
    }
}
