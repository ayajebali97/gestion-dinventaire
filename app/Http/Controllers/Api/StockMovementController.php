<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class StockMovementController extends Controller
{
    /**
     * Récupère tous les mouvements de stock
     */
    public function index(): JsonResponse
    {
        $movements = StockMovement::with(['product', 'supplier'])->latest()->get();
        
        return response()->json([
            'success' => true,
            'data' => $movements,
            'message' => 'Mouvements de stock récupérés avec succès'
        ], 200);
    }

    /**
     * Enregistre une entrée ou sortie de stock
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'type' => 'required|in:entry,exit',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string'
        ]);

        // Obtenir le produit
        $product = Product::find($validated['product_id']);

        // Calculer la nouvelle quantité
        if ($validated['type'] === 'entry') {
            $product->quantity += $validated['quantity'];
        } else {
            // Vérifier que la sortie ne dépasse pas le stock disponible
            if ($product->quantity < $validated['quantity']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stock insuffisant pour cette sortie',
                    'available' => $product->quantity
                ], 422);
            }
            $product->quantity -= $validated['quantity'];
        }

        $product->save();

        // Enregistrer le mouvement
        $movement = StockMovement::create($validated);

        return response()->json([
            'success' => true,
            'data' => $movement->load(['product', 'supplier']),
            'product_updated' => $product,
            'message' => 'Mouvement de stock enregistré avec succès'
        ], 201);
    }

    /**
     * Affiche un mouvement spécifique
     */
    public function show(StockMovement $movement): JsonResponse
    {
        $movement->load(['product', 'supplier']);

        return response()->json([
            'success' => true,
            'data' => $movement,
            'message' => 'Mouvement récupéré avec succès'
        ], 200);
    }

    /**
     * Récupère l'historique des mouvements pour un produit
     */
    public function productHistory(Product $product): JsonResponse
    {
        $movements = $product->stockMovements()->with('supplier')->latest()->get();

        return response()->json([
            'success' => true,
            'product' => $product,
            'movements' => $movements,
            'message' => 'Historique du produit récupéré'
        ], 200);
    }

    /**
     * Récupère les statistiques des mouvements de stock
     */
    public function statistics(): JsonResponse
    {
        $totalEntries = StockMovement::where('type', 'entry')->sum('quantity');
        $totalExits = StockMovement::where('type', 'exit')->sum('quantity');

        // Produits les plus vendus (sorties les plus nombreuses)
        $topProducts = StockMovement::where('type', 'exit')
            ->selectRaw('product_id, SUM(quantity) as total_quantity')
            ->groupBy('product_id')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->with('product')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'total_entries' => $totalEntries,
                'total_exits' => $totalExits,
                'top_products' => $topProducts
            ],
            'message' => 'Statistiques récupérées avec succès'
        ], 200);
    }
}
