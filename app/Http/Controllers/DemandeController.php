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
}
