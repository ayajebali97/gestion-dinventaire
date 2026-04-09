<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Services\StockLedgerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class StockMovementController extends Controller
{
    public function __construct(
        protected StockLedgerService $ledger
    ) {}

    public function index(): View
    {
        $movements = StockMovement::with(['product', 'supplier'])->latest()->paginate(20);

        return view('stock-movements.index', compact('movements'));
    }

    public function create(): View
    {
        return view('stock-movements.create', [
            'products' => Product::with('supplier')->orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
            'types' => ['entry' => 'Entrée', 'exit' => 'Sortie'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'type' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:2000',
        ]);

        try {
            $this->ledger->applyMovement(
                (int) $validated['product_id'],
                $validated['type'],
                (int) $validated['quantity'],
                isset($validated['supplier_id']) ? (int) $validated['supplier_id'] : null,
                $validated['reason'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.stock-movements.index')->with('success', 'Mouvement de stock enregistré et quantité produit mise à jour.');
    }
}
