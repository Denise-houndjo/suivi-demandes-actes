<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Demande;

class DemandeController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'npi' => ['required', 'digits:10'],

            'type_acte' => [
                'required',
                Rule::in([
                    'acte_naissance',
                    'casier_judiciaire',
                    'certificat_residence'
                ])
            ],

            'nombre_copies' => [
                'required',
                'integer',
                'between:1,5'
            ],
        ]);

        $demande = Demande::create($validated);

        return response()->json([
            'message' => 'Demande enregistrée avec succès.',
            'demande' => $demande
        ], 201);
    }

    public function index(Request $request)
{
    $validated = $request->validate([
        'npi' => ['required', 'digits:10'],
        'statut' => [
            'nullable',
            Rule::in([
                'deposee',
                'en_traitement',
                'validee',
                'rejetee'
            ])
        ],
    ]);

    $demandes = Demande::where('npi', $validated['npi'])
        ->when(
            isset($validated['statut']),
            function ($query) use ($validated) {
                $query->where('statut', $validated['statut']);
            }
        )
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json([
        'message' => 'Demandes récupérées avec succès.',
        'demandes' => $demandes
    ], 200);
}

public function updateStatut(Request $request, $id)
{
    // 1. Rechercher la demande
    $demande = Demande::find($id);

    if (!$demande) {
        return response()->json([
            'message' => 'Demande introuvable.'
        ], 404);
    }

    // 2. Vérifier si la demande est déjà terminée
    if (in_array($demande->statut, ['validee', 'rejetee'])) {
        return response()->json([
            'message' => 'Cette demande est déjà terminée. Modification impossible.'
        ], 403);
    }

    // 3. Valider les nouvelles informations
    $validated = $request->validate([
        'statut' => [
            'required',
            Rule::in(['en_traitement', 'validee', 'rejetee'])
        ],
        'motif_rejet' => [
            'required_if:statut,rejetee',
            'nullable',
            'string'
        ]
    ]);

    // 4. Vérifier les transitions autorisées
    if (
        ($demande->statut === 'deposee' && $validated['statut'] !== 'en_traitement') ||
        ($demande->statut === 'en_traitement' && !in_array($validated['statut'], ['validee', 'rejetee']))
    ) {
        return response()->json([
            'message' => 'Transition de statut non autorisée.'
        ], 422);
    }

    // 5. Mettre à jour la demande
    $demande->statut = $validated['statut'];

    if ($validated['statut'] === 'rejetee') {
        $demande->motif_rejet = $validated['motif_rejet'];
    }

    $demande->save();

    // 6. Retourner le résultat
    return response()->json([
        'message' => 'Statut de la demande mis à jour avec succès.',
        'demande' => $demande
    ], 200);
}
public function show($id)
{
    // Rechercher la demande grâce à son identifiant
    $demande = Demande::find($id);

    // Vérifier si la demande existe
    if (!$demande) {
        return response()->json([
            'message' => 'Demande introuvable.'
        ], 404);
    }

    // Retourner les informations de la demande
    return response()->json([
        'message' => 'Demande récupérée avec succès.',
        'demande' => $demande
    ], 200);
}


public function annuler($id)
{
    // 1. Rechercher la demande
    $demande = Demande::find($id);

    // 2. Vérifier si la demande existe
    if (!$demande) {
        return response()->json([
            'message' => 'Demande introuvable.'
        ], 404);
    }

    // 3. Vérifier si la demande peut être annulée
    if ($demande->statut !== 'deposee') {
        return response()->json([
            'message' => 'Cette demande ne peut plus être annulée.'
        ], 403);
    }

    // 4. Modifier le statut
    $demande->statut = 'annulee';

    // 5. Enregistrer la modification
    $demande->save();

    // 6. Retourner le résultat
    return response()->json([
        'message' => 'Demande annulée avec succès.',
        'demande' => $demande
    ], 200);
}


}
