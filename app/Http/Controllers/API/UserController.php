<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Exception;


class UserController extends Controller
{
     // Inscription
    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'nom'             => 'required|string|max:255',
                'prenom'          => 'required|string|max:255',
                'email'           => 'required|string|email|max:255|unique:users,email',
                'mot_de_passe'    => 'required|string|min:8|confirmed',
                'role_id'         => 'required|exists:roles,id',
                'telephone'       => 'nullable|string|max:20',
                'adresse'         => 'nullable|string|max:255',
                'date_naissance'  => 'nullable|date',
                'sexe'            => 'nullable|in:M,F',
            ]);

            $user = User::create([
                'nom'             => $validated['nom'],
                'prenom'          => $validated['prenom'],
                'email'           => $validated['email'],
                'mot_de_passe'    => Hash::make($validated['mot_de_passe']),
                'role_id'         => $validated['role_id'],
                'telephone'       => $validated['telephone'] ?? null,
                'adresse'         => $validated['adresse'] ?? null,
                'date_naissance'  => $validated['date_naissance'] ?? null,
                'sexe'            => $validated['sexe'] ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Utilisateur créé avec succès',
                'user'    => $user,
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors'  => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur : ' . $e->getMessage(),
            ], 500);
        }
    }
    

    // Login
    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'mot_de_passe' => 'required|string',
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->mot_de_passe, $user->mot_de_passe)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email ou mot de passe incorrect'
                ], 401);
            }

            $token = $user->createToken('api-token')->plainTextToken;

            return response()->json([
                'success' => true,
                'user' => $user,
                'token' => $token
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur : ' . $e->getMessage()
            ], 500);
        }
    }

    // Déconnexion
    public function logout(Request $request)
    {
        try {
            $request->user()->tokens()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Déconnecté avec succès'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur : ' . $e->getMessage()
            ], 500);
        }
    }

    // Profil utilisateur
    public function profile(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => $request->user()
        ]);
    }
}
