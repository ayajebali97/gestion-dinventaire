<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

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

    /**
     * Ajoute du stock (entrée)
     */
    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'notes' => 'nullable|string'
        ]);

        $product = Product::find($validated['product_id']);
        $product->quantity += $validated['quantity'];
        $product->save();

        $movement = StockMovement::create([
            'product_id' => $validated['product_id'],
            'supplier_id' => $validated['supplier_id'] ?? null,
            'type' => 'entry',
            'quantity' => $validated['quantity'],
            'reason' => $validated['notes'] ?? 'Stock addition'
        ]);

        return response()->json([
            'success' => true,
            'data' => $movement->load(['product', 'supplier']),
            'product_updated' => $product,
            'message' => 'Stock ajouté avec succès'
        ], 201);
    }

    /**
     * Retire du stock (sortie)
     */
    public function remove(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);

        $product = Product::find($validated['product_id']);
        
        if ($product->quantity < $validated['quantity']) {
            return response()->json([
                'success' => false,
                'message' => 'Stock insuffisant',
                'available' => $product->quantity
            ], 422);
        }

        $product->quantity -= $validated['quantity'];
        $product->save();

        $movement = StockMovement::create([
            'product_id' => $validated['product_id'],
            'type' => 'exit',
            'quantity' => $validated['quantity'],
            'reason' => $validated['notes'] ?? 'Stock removal'
        ]);

        return response()->json([
            'success' => true,
            'data' => $movement->load(['product', 'supplier']),
            'product_updated' => $product,
            'message' => 'Stock retiré avec succès'
        ], 201);
    }

    /**
     * Rapport des produits en sous-stock
     */
    public function lowStockReport(): JsonResponse
    {
        $lowStockProducts = Product::where('quantity', '<', DB::raw('minimum_stock_level'))
            ->with('category')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $lowStockProducts,
            'count' => count($lowStockProducts),
            'message' => 'Produits en sous-stock'
        ], 200);
    }

    /**
     * Stock par catégorie
     */
    public function stockByCategory(): JsonResponse
    {
        $stock = Product::with('category')
            ->selectRaw('category_id, SUM(quantity) as total_quantity, COUNT(*) as product_count, SUM(quantity * price) as total_value')
            ->groupBy('category_id')
            ->get()
            ->map(function ($item) {
                return [
                    'category' => $item->category->name,
                    'product_count' => $item->product_count,
                    'total_quantity' => $item->total_quantity,
                    'total_value' => $item->total_value
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $stock,
            'message' => 'Stock par catégorie'
        ], 200);
    }

    /**
     * Valeur totale de l'inventaire
     */
    public function inventoryValue(): JsonResponse
    {
        $inventoryValue = Product::selectRaw('SUM(quantity * price) as total_value, COUNT(*) as total_products, SUM(quantity) as total_quantity')
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'total_value' => $inventoryValue->total_value ?? 0,
                'total_products' => $inventoryValue->total_products,
                'total_quantity' => $inventoryValue->total_quantity,
                'average_value_per_product' => $inventoryValue->total_products > 0 ? ($inventoryValue->total_value ?? 0) / $inventoryValue->total_products : 0
            ],
            'message' => 'Valeur d\'inventaire'
        ], 200);
    }

    /**
     * Résumé des mouvements
     */
    public function movementSummary(): JsonResponse
    {
        $today = Carbon::now()->startOfDay();
        $week = Carbon::now()->subWeek()->startOfDay();
        $month = Carbon::now()->subMonth()->startOfDay();

        return response()->json([
            'success' => true,
            'data' => [
                'today' => [
                    'entries' => StockMovement::where('type', 'entry')->where('created_at', '>=', $today)->sum('quantity'),
                    'exits' => StockMovement::where('type', 'exit')->where('created_at', '>=', $today)->sum('quantity')
                ],
                'week' => [
                    'entries' => StockMovement::where('type', 'entry')->where('created_at', '>=', $week)->sum('quantity'),
                    'exits' => StockMovement::where('type', 'exit')->where('created_at', '>=', $week)->sum('quantity')
                ],
                'month' => [
                    'entries' => StockMovement::where('type', 'entry')->where('created_at', '>=', $month)->sum('quantity'),
                    'exits' => StockMovement::where('type', 'exit')->where('created_at', '>=', $month)->sum('quantity')
                ]
            ],
            'message' => 'Résumé des mouvements'
        ], 200);
    }
}
