<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use App\Models\Tontine;
use App\Models\Cotisation;
use App\Models\Tour;
use Illuminate\Http\Request;

class OrganisateurController extends Controller
{
    public function dashboard()
    {
        $userId = auth()->id();
        
        $stats = [
            'totalMembres' => Membre::where('user_id', $userId)->count(),
            'totalTontines' => Tontine::where('user_id', $userId)->count(),
            'totalCotisations' => Cotisation::whereHas('tontine', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })->count(),
            'montantTotal' => Cotisation::whereHas('tontine', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })->sum('montant'),
        ];

        $recentCotisations = Cotisation::whereHas('tontine', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->with(['membre', 'tontine'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $tontines = Tontine::where('user_id', $userId)->withCount('cotisations')->get();

        return view('organisateur.dashboard', compact('stats', 'recentCotisations', 'tontines'));
    }
}
