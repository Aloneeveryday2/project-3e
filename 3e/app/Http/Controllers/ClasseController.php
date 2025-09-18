<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classe;
use App\Models\Coordinateur;
use Illuminate\Support\Facades\DB;

class ClasseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classes = Classe::with('coordinateur.user')->get();
        return view('admin.classes.index', compact('classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $coordinateurs = Coordinateur::with('user')->get();
        return view('admin.classes.create', compact('coordinateurs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'niveau' => 'required|string|max:255',
            'annee' => 'required|string|max:255',
            'coordinateur_id' => 'required|exists:coordinateurs,coordinateur_id',
        ]);

        Classe::create([
            'nom' => $request->nom,
            'niveau' => $request->niveau,
            'annee' => $request->annee,
            'coordinateur_id' => $request->coordinateur_id,
        ]);

        return redirect()->route('admin.classes.index')
                        ->with('success', 'Classe créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Classe $classe)
    {
        $classe->load('coordinateur.user', 'etudiants.user');
        return view('admin.classes.show', compact('classe'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Classe $classe)
    {
        $coordinateurs = Coordinateur::with('user')->get();
        return view('admin.classes.edit', compact('classe', 'coordinateurs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Classe $classe)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'niveau' => 'required|string|max:255',
            'annee' => 'required|string|max:255',
            'coordinateur_id' => 'required|exists:coordinateurs,coordinateur_id',
        ]);

        $classe->update([
            'nom' => $request->nom,
            'niveau' => $request->niveau,
            'annee' => $request->annee,
            'coordinateur_id' => $request->coordinateur_id,
        ]);

        return redirect()->route('admin.classes.index')
                        ->with('success', 'Classe mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Classe $classe)
    {
        try {
            $classe->delete();
            return redirect()->route('admin.classes.index')
                            ->with('success', 'Classe supprimée avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('admin.classes.index')
                            ->with('error', 'Impossible de supprimer cette classe car elle contient des étudiants.');
        }
    }

    /**
     * Get classes statistics for dashboard
     */
    public function getStats()
    {
        $stats = [
            'total_classes' => Classe::count(),
            'classes_par_niveau' => Classe::select('niveau', DB::raw('count(*) as total'))
                                         ->groupBy('niveau')
                                         ->get(),
            'etudiants_par_classe' => Classe::withCount('etudiants')->get(),
        ];

        return response()->json($stats);
    }
}
