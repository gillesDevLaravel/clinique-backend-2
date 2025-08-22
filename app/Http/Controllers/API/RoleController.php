<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use Illuminate\Database\QueryException;

class RoleController extends Controller
{
    /**
     * liste tous les roles
     */
    public function index()
    {
        try {
            $roles = Role::all();
            return response()->json(['success' => true, 'roles' => $roles], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()], 500);
        }
    }

    /**
     * creer un role.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|unique:roles,nom'
        ]);

        try {
            $role = Role::create([
                'nom' => $request->nom
            ]);

            return response()->json(['success' => true, 'role' => $role], 201);
        } catch (QueryException $e) {
            return response()->json(['success' => false, 'message' => 'Erreur base de données : ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()], 500);
        }
    }

    /**
     * afficher un role specifique.
     */
    public function show(string $id)
    {
        try {
            $role = Role::find($id);
            if (!$role) {
                return response()->json(['success' => false, 'message' => 'Rôle introuvable'], 404);
            }

            return response()->json(['success' => true, 'role' => $role], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()], 500);
        }
    }

    /**
     * modifier un role.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nom' => 'required|string|unique:roles,nom,' . $id
        ]);

        try {
            $role = Role::find($id);
            if (!$role) {
                return response()->json(['success' => false, 'message' => 'Rôle introuvable'], 404);
            }

            $role->update(['nom' => $request->nom]);

            return response()->json(['success' => true, 'role' => $role], 200);
        } catch (QueryException $e) {
            return response()->json(['success' => false, 'message' => 'Erreur base de données : ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()], 500);
        }
    }

    /**
     * supprimer un role.
     */
    public function destroy(string $id)
    {
        try {
            $role = Role::find($id);
            if (!$role) {
                return response()->json(['success' => false, 'message' => 'Rôle introuvable'], 404);
            }

            $role->delete();

            return response()->json(['success' => true, 'message' => 'Rôle supprimé avec succès'], 200);
        } catch (QueryException $e) {
            return response()->json(['success' => false, 'message' => 'Erreur base de données : ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()], 500);
        }
    }
    
}
