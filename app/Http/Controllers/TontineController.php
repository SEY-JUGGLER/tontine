<?php

namespace App\Http\Controllers;

use App\Models\Tontine;
use Illuminate\Http\Request;

class TontineController extends Controller
{
    public function index()
    {
        $tontines = Tontine::where('user_id', auth()->id())
            ->withCount('membres', 'cotisations')
            ->latest()
            ->paginate(10);
        return view('organisateur.tontines.index', compact('tontines'));
    }

    public function create()
    {
        return view('organisateur.tontines.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'montant' => 'required|numeric|min:0',
            'date_debut' => 'required|date',
        ]);

        Tontine::create([
            ...$request->all(),
            'user_id' => auth()->id()
        ]);

        return redirect()->route('organisateur.tontines.index')->with('success', 'Tontine creee avec succes');
    }

    public function show(Tontine $tontine)
    {
        if ($tontine->user_id !== auth()->id()) {
            abort(403);
        }
        $tontine->load('membres', 'cotisations');
        return view('organisateur.tontines.show', compact('tontine'));
    }

    public function edit(Tontine $tontine)
    {
        if ($tontine->user_id !== auth()->id()) {
            abort(403);
        }
        return view('organisateur.tontines.edit', compact('tontine'));
    }

    public function update(Request $request, Tontine $tontine)
    {
        if ($tontine->user_id !== auth()->id()) {
            abort(403);
        }
        $request->validate([
            'nom' => 'required|string|max:255',
            'montant' => 'required|numeric|min:0',
            'date_debut' => 'required|date',
        ]);

        $tontine->update($request->all());

        return redirect()->route('organisateur.tontines.index')->with('success', 'Tontine mise a jour');
    }

    public function destroy(Tontine $tontine)
    {
        if ($tontine->user_id !== auth()->id()) {
            abort(403);
        }
        $tontine->delete();

        return redirect()->route('organisateur.tontines.index')->with('success', 'Tontine supprimee');
    }
}
