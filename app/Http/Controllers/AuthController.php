<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function register(Request $request)
{
    // Vérifier les informations reçues
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'unique:users,email'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    // Créer le compte utilisateur
    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'npi' => $validated['npi'],
        'password' => $validated['password'],
        'role' => 'usager',
    ]);

    // Générer un jeton d'authentification
    $token = $user->createToken('auth_token')->plainTextToken;

    // Retourner la réponse
    return response()->json([
        'message' => 'Compte créé avec succès.',
        'user' => $user,
        'token' => $token,
    ], 201);
}

public function login(Request $request)
{
    // Vérifier les informations reçues
    $validated = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
        'npi' => ['required', 'digits:10', 'unique:users,npi'],
    ]);

    // Rechercher l'utilisateur
    $user = User::where('email', $validated['email'])->first();

    // Vérifier le mot de passe
    if (!$user || !Hash::check($validated['password'], $user->password)) {
        return response()->json([
            'message' => 'Adresse email ou mot de passe incorrect.'
        ], 401);
    }

    // Créer un jeton
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message' => 'Connexion réussie.',
        'user' => $user,
        'token' => $token,
    ], 200);
}
public function logout(Request $request)
{
    // Supprimer le jeton utilisé pour la connexion actuelle
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'message' => 'Déconnexion réussie.'
    ], 200);
}
}
