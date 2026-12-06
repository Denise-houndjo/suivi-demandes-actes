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
}
