<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $permissions = Permission::all();
            return response()->json(['success' => true, 'permissions' => $permissions], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|unique:permissions,nom'
        ]);

        try {
            $permission = Permission::create([
                'nom' => $request->nom
            ]);

            return response()->json(['success' => true, 'permission' => $permission], 201);
        } catch (QueryException $e) {
            return response()->json(['success' => false, 'message' => 'Erreur base de données : ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $permission = Permission::find($id);
            if (!$permission) {
                return response()->json(['success' => false, 'message' => 'Permission introuvable'], 404);
            }

            return response()->json(['success' => true, 'permission' => $permission], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nom' => 'required|string|unique:permissions,nom,' . $id
        ]);

        try {
            $permission = Permission::find($id);
            if (!$permission) {
                return response()->json(['success' => false, 'message' => 'Permission introuvable'], 404);
            }

            $permission->update(['nom' => $request->nom]);

            return response()->json(['success' => true, 'permission' => $permission], 200);
        } catch (QueryException $e) {
            return response()->json(['success' => false, 'message' => 'Erreur base de données : ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $permission = Permission::find($id);
            if (!$permission) {
                return response()->json(['success' => false, 'message' => 'Permission introuvable'], 404);
            }

            $permission->delete();

            return response()->json(['success' => true, 'message' => 'Permission supprimée avec succès'], 200);
        } catch (QueryException $e) {
            return response()->json(['success' => false, 'message' => 'Erreur base de données : ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()], 500);
        }
    }
    
}
