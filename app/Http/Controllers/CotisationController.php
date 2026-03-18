<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use App\Models\Membre;
use App\Models\Tontine;
use Illuminate\Http\Request;

class CotisationController extends Controller
{
    public function index()
    {
        $cotisations = Cotisation::whereHas('tontine', function($q) {
                $q->where('user_id', auth()->id());
            })
            ->with(['membre', 'tontine'])
            ->latest()
            ->paginate(10);
        return view('organisateur.cotisations.index', compact('cotisations'));
    }

    public function create()
    {
        $membres = Membre::where('user_id', auth()->id())->get();
        $tontines = Tontine::where('user_id', auth()->id())->get();
        return view('organisateur.cotisations.create', compact('membres', 'tontines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'membre_id' => 'required|exists:membres,id',
            'tontine_id' => 'required|exists:tontines,id',
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
        ]);

        $tontine = Tontine::find($request->tontine_id);
        if ($tontine->user_id !== auth()->id()) {
            abort(403);
        }

        Cotisation::create($request->all());

        return redirect()->route('organisateur.cotisations.index')->with('success', 'Cotisation enregistree');
    }

    public function show(Cotisation $cotisation)
    {
        if ($cotisation->tontine->user_id !== auth()->id()) {
            abort(403);
        }
        return view('organisateur.cotisations.show', compact('cotisation'));
    }

    public function edit(Cotisation $cotisation)
    {
        if ($cotisation->tontine->user_id !== auth()->id()) {
            abort(403);
        }
        $membres = Membre::where('user_id', auth()->id())->get();
        $tontines = Tontine::where('user_id', auth()->id())->get();
        return view('organisateur.cotisations.edit', compact('cotisation', 'membres', 'tontines'));
    }

    public function update(Request $request, Cotisation $cotisation)
    {
        if ($cotisation->tontine->user_id !== auth()->id()) {
            abort(403);
        }
        $request->validate([
            'membre_id' => 'required|exists:membres,id',
            'tontine_id' => 'required|exists:tontines,id',
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
        ]);

        $cotisation->update($request->all());

        return redirect()->route('organisateur.cotisations.index')->with('success', 'Cotisation mise a jour');
    }

    public function destroy(Cotisation $cotisation)
    {
        if ($cotisation->tontine->user_id !== auth()->id()) {
            abort(403);
        }
        $cotisation->delete();

        return redirect()->route('organisateur.cotisations.index')->with('success', 'Cotisation supprimee');
    }
}
