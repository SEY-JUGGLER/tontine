<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use App\Models\Tontine;
use App\Models\Cotisation;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'totalMembres' => Membre::count(),
            'totalTontines' => Tontine::count(),
            'totalCotisations' => Cotisation::count(),
            'totalTours' => Tour::count(),
            'montantTotal' => Cotisation::sum('montant'),
            'totalOrganisateurs' => User::where('role', 'organisateur')->count(),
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
        
        $tontinesParOrganisateur = User::where('role', 'organisateur')
            ->withCount('tontines')
            ->having('tontines_count', '>', 0)
            ->get();

        return view('admin.pages.dashboard', compact('stats', 'recentCotisations', 'cotisationsParMois', 'tontines', 'tontinesParOrganisateur'));
    }

    public function tontinesIndex()
    {
        $tontines = Tontine::withCount('membres', 'cotisations')->latest()->paginate(10);
        return view('admin.pages.tontines.index', compact('tontines'));
    }

    public function tontinesCreate()
    {
        return view('admin.pages.tontines.create');
    }

    public function tontinesStore(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'montant' => 'required|numeric|min:0',
            'date_debut' => 'required|date',
        ]);

        Tontine::create($request->all());

        return redirect()->route('admin.tontines.index')->with('success', 'Tontine creee avec succes');
    }

    public function tontinesEdit(Tontine $tontine)
    {
        return view('admin.pages.tontines.edit', compact('tontine'));
    }

    public function tontinesShow(Tontine $tontine)
    {
        return view('admin.pages.tontines.show', compact('tontine'));
    }

    public function tontinesUpdate(Request $request, Tontine $tontine)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'montant' => 'required|numeric|min:0',
            'date_debut' => 'required|date',
        ]);

        $tontine->update($request->all());

        return redirect()->route('admin.tontines.index')->with('success', 'Tontine mise a jour');
    }

    public function tontinesDestroy(Tontine $tontine)
    {
        $tontine->delete();
        return redirect()->route('admin.tontines.index')->with('success', 'Tontine supprimee');
    }

    public function membresIndex()
    {
        $membres = Membre::withCount('cotisations')->latest()->paginate(10);
        return view('admin.pages.membres.index', compact('membres'));
    }

    public function membresCreate()
    {
        return view('admin.pages.membres.create');
    }

    public function membresStore(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:membres,email',
            'telephone' => 'required|string|max:20',
        ]);

        Membre::create($request->all());

        return redirect()->route('admin.membres.index')->with('success', 'Membre cree');
    }

    public function membresEdit(Membre $membre)
    {
        return view('admin.pages.membres.edit', compact('membre'));
    }

    public function membresShow(Membre $membre)
    {
        return view('admin.pages.membres.show', compact('membre'));
    }

    public function membresUpdate(Request $request, Membre $membre)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:membres,email,' . $membre->id,
            'telephone' => 'required|string|max:20',
        ]);

        $membre->update($request->all());

        return redirect()->route('admin.membres.index')->with('success', 'Membre mis a jour');
    }

    public function membresDestroy(Membre $membre)
    {
        $membre->delete();
        return redirect()->route('admin.membres.index')->with('success', 'Membre supprime');
    }

    public function cotisationsIndex()
    {
        $cotisations = Cotisation::with(['membre', 'tontine'])->latest()->paginate(10);
        return view('admin.pages.cotisations.index', compact('cotisations'));
    }

    public function cotisationsCreate()
    {
        $membres = Membre::all();
        $tontines = Tontine::all();
        return view('admin.pages.cotisations.create', compact('membres', 'tontines'));
    }

    public function cotisationsStore(Request $request)
    {
        $request->validate([
            'membre_id' => 'required|exists:membres,id',
            'tontine_id' => 'required|exists:tontines,id',
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
        ]);

        Cotisation::create($request->all());

        return redirect()->route('admin.cotisations.index')->with('success', 'Cotisation enregistree');
    }

    public function cotisationsDestroy(Cotisation $cotisation)
    {
        $cotisation->delete();
        return redirect()->route('admin.cotisations.index')->with('success', 'Cotisation supprimee');
    }

    public function cotisationsShow(Cotisation $cotisation)
    {
        return view('admin.pages.cotisations.show', compact('cotisation'));
    }

    public function toursIndex()
    {
        $tours = Tour::with(['membre', 'tontine'])->latest()->paginate(10);
        return view('admin.pages.tours.index', compact('tours'));
    }

    public function toursCreate()
    {
        $membres = Membre::all();
        $tontines = Tontine::all();
        return view('admin.pages.tours.create', compact('membres', 'tontines'));
    }

    public function toursStore(Request $request)
    {
        $request->validate([
            'tontine_id' => 'required|exists:tontines,id',
            'membre_id' => 'required|exists:membres,id',
            'ordre_passage' => 'required|integer|min:1',
        ]);

        Tour::create($request->all());

        return redirect()->route('admin.tours.index')->with('success', 'Tour enregistre');
    }

    public function toursDestroy(Tour $tour)
    {
        $tour->delete();
        return redirect()->route('admin.tours.index')->with('success', 'Tour supprime');
    }

    public function toursShow(Tour $tour)
    {
        return view('admin.pages.tours.show', compact('tour'));
    }

    public function organisateursIndex()
    {
        $organisateurs = User::where('role', 'organisateur')->latest()->paginate(10);
        return view('admin.pages.organisateurs.index', compact('organisateurs'));
    }
}
