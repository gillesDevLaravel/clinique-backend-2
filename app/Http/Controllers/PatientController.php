<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PatientController extends Controller
{
     /**
     * Enregistrer un nouveau patient
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'date_naissance' => 'nullable|date',
                'sexe' => 'nullable|in:M,F',
                'groupe_sanguin' => 'nullable|string|max:10',
                'antecedents' => 'nullable|string',
            ]);

            $patient = Patient::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Patient créé avec succès',
                'data' => $patient
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error("Erreur création patient : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la création'
            ], 500);
        }
    }

    /**
     * Afficher les infos d’un patient
     */
    public function show($id)
    {
        try {
            $patient = Patient::with('user')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $patient
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Patient introuvable'
            ], 404);
        }
    }

    /**
     * Mettre à jour les infos d’un patient
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'date_naissance' => 'nullable|date',
                'sexe' => 'nullable|in:M,F',
                'groupe_sanguin' => 'nullable|string|max:10',
                'antecedents' => 'nullable|string',
            ]);

            $patient = Patient::findOrFail($id);
            $patient->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Patient mis à jour avec succès',
                'data' => $patient
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error("Erreur update patient : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Patient introuvable ou erreur serveur'
            ], 500);
        }
    }

    /**
     * Supprimer un patient
     */
    public function destroy($id)
    {
        try {
            $patient = Patient::findOrFail($id);
            $patient->delete();

            return response()->json([
                'success' => true,
                'message' => 'Patient supprimé avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Impossible de supprimer le patient'
            ], 500);
        }
    }
}
