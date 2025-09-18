<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Presence;
use App\Models\Seance;
use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PresenceController extends Controller
{
    /**
     * Marquer une présence individuelle
     */
    public function marquerPresence(Request $request)
    {
        $validated = $request->validate([
            'seance_id' => 'required|exists:seances,seance_id',
            'etudiant_id' => 'required|exists:etudiants,etudiant_id',
            'statut' => 'required|in:present,retard,absent',
            'heure_arrivee' => 'nullable|date_format:H:i',
            'motif' => 'nullable|string|max:255',
        ]);

        try {
            $presence = Presence::updateOrCreate(
                [
                    'seance_id' => $validated['seance_id'],
                    'etudiant_id' => $validated['etudiant_id'],
                ],
                [
                    'statut' => $validated['statut'],
                    'heure_arrivee' => $validated['statut'] === 'retard' && isset($validated['heure_arrivee']) ? 
                        Carbon::createFromFormat('H:i', $validated['heure_arrivee']) : null,
                    'motif' => $validated['motif'] ?? null,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Présence enregistrée avec succès',
                'data' => $presence
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement de la présence',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Marquer plusieurs présences
     */
    public function marquerPresencesMultiples(Request $request)
    {
        $validated = $request->validate([
            'seance_id' => 'required|exists:seances,seance_id',
            'presences' => 'required|array',
            'presences.*.etudiant_id' => 'required|exists:etudiants,etudiant_id',
            'presences.*.statut' => 'required|in:present,retard,absent',
            'presences.*.heure_arrivee' => 'nullable|date_format:H:i',
            'presences.*.motif' => 'nullable|string|max:255',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                foreach ($validated['presences'] as $presenceData) {
                    Presence::updateOrCreate(
                        [
                            'seance_id' => $validated['seance_id'],
                            'etudiant_id' => $presenceData['etudiant_id'],
                        ],
                        [
                            'statut' => $presenceData['statut'],
                            'heure_arrivee' => $presenceData['statut'] === 'retard' && isset($presenceData['heure_arrivee']) ? 
                                Carbon::createFromFormat('H:i', $presenceData['heure_arrivee']) : null,
                            'motif' => $presenceData['motif'] ?? null,
                        ]
                    );
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Présences enregistrées avec succès'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement des présences',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer les présences d'une séance
     */
    public function getPresencesSeance($seanceId)
    {
        try {
            $seance = Seance::findOrFail($seanceId);
            $presences = Presence::with(['etudiant.user'])
                ->where('seance_id', $seanceId)
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'seance' => $seance,
                    'presences' => $presences
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des présences',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer les présences d'un étudiant
     */
    public function getPresencesEtudiant($etudiantId)
    {
        try {
            $etudiant = Etudiant::findOrFail($etudiantId);
            $presences = Presence::with(['seance.emploiDuTemps.module'])
                ->where('etudiant_id', $etudiantId)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'etudiant' => $etudiant,
                    'presences' => $presences
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des présences',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer les statistiques de présence
     */
    public function getStatistiquesPresence(Request $request)
    {
        try {
            $query = Presence::query();

            // Filtres optionnels
            if ($request->filled('etudiant_id')) {
                $query->where('etudiant_id', $request->etudiant_id);
            }

            if ($request->filled('seance_id')) {
                $query->where('seance_id', $request->seance_id);
            }

            if ($request->filled('date_debut') && $request->filled('date_fin')) {
                $query->whereHas('seance', function ($q) use ($request) {
                    $q->whereBetween('date_seance', [$request->date_debut, $request->date_fin]);
                });
            }

            $statistiques = [
                'total' => $query->count(),
                'presents' => $query->where('statut', 'present')->count(),
                'absents' => $query->where('statut', 'absent')->count(),
                'retards' => $query->where('statut', 'retard')->count(),
            ];

            $statistiques['taux_presence'] = $statistiques['total'] > 0 ? 
                round(($statistiques['presents'] / $statistiques['total']) * 100, 2) : 0;

            return response()->json([
                'success' => true,
                'data' => $statistiques
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du calcul des statistiques',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}