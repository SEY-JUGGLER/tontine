<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use App\Models\Tontine;
use App\Models\Cotisation;
use App\Models\Tour;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalMembres' => Membre::count(),
            'totalTontines' => Tontine::count(),
            'totalCotisations' => Cotisation::count(),
            'totalTours' => Tour::count(),
            'montantTotal' => Cotisation::sum('montant'),
            'montantTontine' => Tontine::sum('montant'),
        ];

        $recentCotisations = Cotisation::with(['membre', 'tontine'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $cotisationsParMois = Cotisation::selectRaw('MONTH(created_at) as mois, SUM(montant) as total')
            ->whereYear('created_at', date('Y'))
            ->groupBy('mois')
            ->orderBy('mois')
            ->get();

        $tontines = Tontine::withCount('cotisations')->get();

        return view('admin.pages.dashboard', compact('stats', 'recentCotisations', 'cotisationsParMois', 'tontines'));
    }
}
