<?php

namespace App\Http\Controllers\Api;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class SupplierController extends Controller
{
    /**
     * Récupère tous les fournisseurs
     */
    public function index(): JsonResponse
    {
        $suppliers = Supplier::with(['products', 'stockMovements'])->get();
        
        return response()->json([
            'success' => true,
            'data' => $suppliers,
            'message' => 'Fournisseurs récupérés avec succès'
        ], 200);
    }

    /**
     * Crée un nouveau fournisseur
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:suppliers',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string'
        ]);

        $supplier = Supplier::create($validated);

        return response()->json([
            'success' => true,
            'data' => $supplier,
            'message' => 'Fournisseur créé avec succès'
        ], 201);
    }

    /**
     * Affiche un fournisseur spécifique
     */
    public function show(Supplier $supplier): JsonResponse
    {
        $supplier->load(['products', 'stockMovements']);

        return response()->json([
            'success' => true,
            'data' => $supplier,
            'message' => 'Fournisseur récupéré avec succès'
        ], 200);
    }

    /**
     * Met à jour un fournisseur
     */
    public function update(Request $request, Supplier $supplier): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:suppliers,email,' . $supplier->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string'
        ]);

        $supplier->update($validated);

        return response()->json([
            'success' => true,
            'data' => $supplier,
            'message' => 'Fournisseur mis à jour avec succès'
        ], 200);
    }

    /**
     * Supprime un fournisseur
     */
    public function destroy(Supplier $supplier): JsonResponse
    {
        $supplier->delete();

        return response()->json([
            'success' => true,
            'message' => 'Fournisseur supprimé avec succès'
        ], 200);
    }
}
