<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockLedgerService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class StockMovementController extends Controller
{
    public function __construct(
        protected StockLedgerService $ledger
    ) {}

    public function index(): JsonResponse
    {
        $movements = StockMovement::with(['product', 'supplier'])->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $movements,
            'message' => 'Mouvements de stock récupérés avec succès',
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'type' => ['required', 'string', Rule::in([
                'entry', 'exit', 'entree', 'entrée', 'sortie', 'in', 'out',
            ])],
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string',
        ]);

        try {
            $movement = $this->ledger->applyMovement(
                (int) $validated['product_id'],
                $validated['type'],
                (int) $validated['quantity'],
                $validated['supplier_id'] ?? null,
                $validated['reason'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        $movement->load(['product', 'supplier']);

        return response()->json([
            'success' => true,
            'data' => $movement,
            'product_updated' => $movement->product->fresh(),
            'message' => 'Mouvement de stock enregistré avec succès',
        ], 201);
    }

    public function show(StockMovement $movement): JsonResponse
    {
        $movement->load(['product', 'supplier']);

        return response()->json([
            'success' => true,
            'data' => $movement,
            'message' => 'Mouvement récupéré avec succès',
        ], 200);
    }

    public function productHistory(Product $product): JsonResponse
    {
        $movements = $product->stockMovements()->with('supplier')->latest()->get();

        return response()->json([
            'success' => true,
            'product' => $product,
            'movements' => $movements,
            'message' => 'Historique du produit récupéré',
        ], 200);
    }

    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'notes' => 'nullable|string',
        ]);

        try {
            $movement = $this->ledger->addEntry(
                (int) $validated['product_id'],
                (int) $validated['quantity'],
                isset($validated['supplier_id']) ? (int) $validated['supplier_id'] : null,
                $validated['notes'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'data' => $movement->load(['product', 'supplier']),
            'product_updated' => $movement->product->fresh(),
            'message' => 'Stock ajouté avec succès',
        ], 201);
    }

    public function remove(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        try {
            $movement = $this->ledger->addExit(
                (int) $validated['product_id'],
                (int) $validated['quantity'],
                $validated['notes'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'available' => Product::find($validated['product_id'])?->quantity,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'data' => $movement->load(['product', 'supplier']),
            'product_updated' => $movement->product->fresh(),
            'message' => 'Stock retiré avec succès',
        ], 201);
    }

    public function lowStockReport(): JsonResponse
    {
        $lowStockProducts = Product::query()
            ->whereColumn('quantity', '<=', 'minimum_stock_level')
            ->with('category')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $lowStockProducts,
            'count' => $lowStockProducts->count(),
            'message' => 'Produits en sous-stock',
        ], 200);
    }

    public function stockByCategory(): JsonResponse
    {
        $rows = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->selectRaw('categories.id, categories.name as category, COUNT(products.id) as product_count, SUM(products.quantity) as total_quantity, SUM(products.quantity * products.price) as total_value')
            ->groupBy('categories.id', 'categories.name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $rows,
            'message' => 'Stock par catégorie',
        ], 200);
    }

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
                'average_value_per_product' => $inventoryValue->total_products > 0 ? ($inventoryValue->total_value ?? 0) / $inventoryValue->total_products : 0,
            ],
            'message' => 'Valeur d\'inventaire',
        ], 200);
    }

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
                    'exits' => StockMovement::where('type', 'exit')->where('created_at', '>=', $today)->sum('quantity'),
                ],
                'week' => [
                    'entries' => StockMovement::where('type', 'entry')->where('created_at', '>=', $week)->sum('quantity'),
                    'exits' => StockMovement::where('type', 'exit')->where('created_at', '>=', $week)->sum('quantity'),
                ],
                'month' => [
                    'entries' => StockMovement::where('type', 'entry')->where('created_at', '>=', $month)->sum('quantity'),
                    'exits' => StockMovement::where('type', 'exit')->where('created_at', '>=', $month)->sum('quantity'),
                ],
            ],
            'message' => 'Résumé des mouvements',
        ], 200);
    }
}
