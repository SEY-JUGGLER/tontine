<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use Illuminate\Http\Request;

class MembreController extends Controller
{
    public function index()
    {
        $membres = Membre::where('user_id', auth()->id())
            ->withCount('cotisations')
            ->latest()
            ->paginate(10);
        return view('organisateur.membres.index', compact('membres'));
    }

    public function create()
    {
        return view('organisateur.membres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:membres,email',
            'telephone' => 'required|string|max:20',
        ]);

        Membre::create([
            ...$request->all(),
            'user_id' => auth()->id()
        ]);

        return redirect()->route('organisateur.membres.index')->with('success', 'Membre cree');
    }

    public function show(Membre $membre)
    {
        if ($membre->user_id !== auth()->id()) {
            abort(403);
        }
        $membre->load('cotisations', 'tontines');
        return view('organisateur.membres.show', compact('membre'));
    }

    public function edit(Membre $membre)
    {
        if ($membre->user_id !== auth()->id()) {
            abort(403);
        }
        return view('organisateur.membres.edit', compact('membre'));
    }

    public function update(Request $request, Membre $membre)
    {
        if ($membre->user_id !== auth()->id()) {
            abort(403);
        }
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:membres,email,' . $membre->id,
            'telephone' => 'required|string|max:20',
        ]);

        $membre->update($request->all());

        return redirect()->route('organisateur.membres.index')->with('success', 'Membre mis a jour');
    }

    public function destroy(Membre $membre)
    {
        if ($membre->user_id !== auth()->id()) {
            abort(403);
        }
        $membre->delete();

        return redirect()->route('organisateur.membres.index')->with('success', 'Membre supprime');
    }
}
