<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\Membre;
use App\Models\Tontine;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function index()
    {
        $tours = Tour::whereHas('tontine', function($q) {
                $q->where('user_id', auth()->id());
            })
            ->with(['membre', 'tontine'])
            ->latest()
            ->paginate(10);
        return view('organisateur.tours.index', compact('tours'));
    }

    public function create()
    {
        $membres = Membre::where('user_id', auth()->id())->get();
        $tontines = Tontine::where('user_id', auth()->id())->get();
        return view('organisateur.tours.create', compact('membres', 'tontines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tontine_id' => 'required|exists:tontines,id',
            'membre_id' => 'required|exists:membres,id',
            'ordre_passage' => 'required|integer|min:1',
        ]);

        $tontine = Tontine::find($request->tontine_id);
        if ($tontine->user_id !== auth()->id()) {
            abort(403);
        }

        Tour::create($request->all());

        return redirect()->route('organisateur.tours.index')->with('success', 'Tour enregistre');
    }

    public function show(Tour $tour)
    {
        if ($tour->tontine->user_id !== auth()->id()) {
            abort(403);
        }
        return view('organisateur.tours.show', compact('tour'));
    }

    public function edit(Tour $tour)
    {
        if ($tour->tontine->user_id !== auth()->id()) {
            abort(403);
        }
        $membres = Membre::where('user_id', auth()->id())->get();
        $tontines = Tontine::where('user_id', auth()->id())->get();
        return view('organisateur.tours.edit', compact('tour', 'membres', 'tontines'));
    }

    public function update(Request $request, Tour $tour)
    {
        if ($tour->tontine->user_id !== auth()->id()) {
            abort(403);
        }
        $request->validate([
            'tontine_id' => 'required|exists:tontines,id',
            'membre_id' => 'required|exists:membres,id',
            'ordre_passage' => 'required|integer|min:1',
        ]);

        $tour->update($request->all());

        return redirect()->route('organisateur.tours.index')->with('success', 'Tour mis a jour');
    }

    public function destroy(Tour $tour)
    {
        if ($tour->tontine->user_id !== auth()->id()) {
            abort(403);
        }
        $tour->delete();

        return redirect()->route('organisateur.tours.index')->with('success', 'Tour supprime');
    }
}
