<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    /**
     * Récupère tous les produits
     */
    public function index(): JsonResponse
    {
        $products = Product::with(['category', 'supplier', 'stockMovements'])->get();
        
        return response()->json([
            'success' => true,
            'data' => $products,
            'message' => 'Produits récupérés avec succès'
        ], 200);
    }

    /**
     * Crée un nouveau produit
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'quantity' => 'required|integer|min:0',
            'minimum_stock_level' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        $product = Product::create($validated)->load(['category', 'supplier']);

        return response()->json([
            'success' => true,
            'data' => $product,
            'message' => 'Produit créé avec succès'
        ], 201);
    }

    /**
     * Affiche un produit spécifique
     */
    public function show(Product $product): JsonResponse
    {
        $product->load(['category', 'supplier', 'stockMovements']);

        return response()->json([
            'success' => true,
            'data' => $product,
            'message' => 'Produit récupéré avec succès'
        ], 200);
    }

    /**
     * Met à jour un produit
     */
    public function update(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|numeric|min:0.01',
            'quantity' => 'sometimes|integer|min:0',
            'minimum_stock_level' => 'sometimes|integer|min:0',
            'category_id' => 'sometimes|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        $product->update($validated);
        $product->load(['category', 'supplier']);

        return response()->json([
            'success' => true,
            'data' => $product,
            'message' => 'Produit mis à jour avec succès'
        ], 200);
    }

    /**
     * Supprime un produit
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produit supprimé avec succès'
        ], 200);
    }

    /**
     * Récupère les produits avec stock faible
     */
    public function lowStock(): JsonResponse
    {
        $products = Product::lowStockProducts();

        return response()->json([
            'success' => true,
            'data' => $products,
            'count' => count($products),
            'message' => 'Produits avec stock faible récupérés'
        ], 200);
    }

}
