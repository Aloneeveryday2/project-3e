<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CoordinateurController extends Controller
{   

    /**
     * Display the coordinateur dashboard.
     */
    public function coordinateurDashboard()
    {
        $user = auth()->guard('web')->user();
        
        if (!$user) {
            abort(401, 'Vous devez être connecté');
        }
        
        $coordinateur = \App\Models\Coordinateur::where('user_id', $user->user_id)->with('user')->first();
        
        if (!$coordinateur) {
            abort(403, 'Accès non autorisé. Vous devez être un coordinateur pour accéder à cette page.');
        }
        
        // Calculer les statistiques
        $stats = [
            'total_etudiants' => \App\Models\Etudiant::count(),
            'total_professeurs' => \App\Models\Professeur::count(),
            'total_classes' => \App\Models\Classe::count(),
            'total_presences' => \App\Models\Presence::count(),
            'etudiants_exclus' => \App\Models\Etudiant::where('statut', 'inactif')->count(),
            'etudiants_en_danger' => \App\Models\Etudiant::where('moyenne', '<', 10)->count(),
            'absences_non_justifiees' => \App\Models\Presence::where('statut', 'absent')->where('justifie', false)->count(),
        ];
        
        // Récupérer les classes du coordinateur
        $classes = \App\Models\Classe::where('coordinateur_id', $coordinateur->coordinateur_id)->get();
        
        // Récupérer les notifications du coordinateur
        $notifications = \App\Models\Notification::where('destinataire_id', $coordinateur->coordinateur_id)
            ->where('destinataire_type', 'coordinateur')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('coordinateurs.dashboard', compact('coordinateur', 'stats', 'classes', 'notifications'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $coordinateurs = \App\Models\Coordinateur::all();
        $coordinateursActifs = $coordinateurs->count();
        
        return view('admin.coordi.index', compact('coordinateurs', 'coordinateursActifs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('admin.coordi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'mot_de_passe' => 'required|min:6',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'niveau' => 'required|string|max:255',
            'matricule' => 'required|string|max:50|unique:coordinateurs,matricule',
        ]);

        // Créer l'utilisateur
        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'mot_de_passe' => Hash::make($request->mot_de_passe),
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
            'matricule' => $request->matricule,
            'niveau' => $request->niveau,
            'role_id' => 3 // Coordinateur
        ]);

        // Créer manuellement l'entrée dans la table coordinateurs
        \App\Models\Coordinateur::create([
            'user_id' => $user->user_id,
            'matricule' => $request->matricule,
            'niveau' => $request->niveau,
        ]);

        return redirect()->route('admin.coordinateur.index')->with('success', 'Coordinateur créé avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('admin.coordi.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $coordinateur = \App\Models\Coordinateur::with('user')->findOrFail($id);
        
        return view('admin.coordi.edit', compact('coordinateur'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $coordinateur = \App\Models\Coordinateur::with('user')->findOrFail($id);
        
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $coordinateur->user_id . ',user_id',
            'mot_de_passe' => 'nullable|min:6',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'niveau' => 'required|string|max:255',
            'matricule' => 'required|string|max:50|unique:coordinateurs,matricule,' . $id . ',coordinateur_id',
        ]);

        try {
            // Mise à jour des données utilisateur
            $userData = [
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'adresse' => $request->adresse,
                'matricule' => $request->matricule,
                'niveau' => $request->niveau,
            ];
            
            // Mise à jour du mot de passe seulement s'il est fourni
            if ($request->filled('mot_de_passe')) {
                $userData['mot_de_passe'] = Hash::make($request->mot_de_passe);
            }
            
            $coordinateur->user->update($userData);
            
            // Mise à jour des données coordinateur
            $coordinateur->update([
                'matricule' => $request->matricule,
                'niveau' => $request->niveau,
            ]);
            
            return redirect()->route('admin.coordinateur.show', $id)->with('success', 'Coordinateur modifié avec succès ✅');
            
        } catch (\Exception $e) {
            logger('Erreur lors de la modification du coordinateur: ' . $e->getMessage());
            
            return redirect()->back()->with('error', 'Erreur lors de la modification du coordinateur. Veuillez réessayer.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return view('admin.coordi.destroy');
    }
}
