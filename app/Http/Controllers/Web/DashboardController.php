<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\StockMovement;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $lowStockCount = Product::lowStockCount();
        $outOfStockCount = Product::outOfStockCount();

        return view('dashboard', [
            'productCount' => Product::count(),
            'categoryCount' => Category::count(),
            'supplierCount' => Supplier::count(),
            'lowStockCount' => $lowStockCount,
            'outOfStockCount' => $outOfStockCount,
            'lowStockProducts' => Product::with(['category', 'supplier'])
                ->whereColumn('quantity', '<=', 'minimum_stock_level')
                ->orderBy('quantity')
                ->limit(8)
                ->get(),
            'inventory' => Product::query()
                ->selectRaw('SUM(quantity * price) as total_value, SUM(quantity) as total_units')
                ->first(),
            'recentMovements' => StockMovement::with(['product', 'supplier'])
                ->latest()
                ->limit(10)
                ->get(),
        ]);
    }
}
