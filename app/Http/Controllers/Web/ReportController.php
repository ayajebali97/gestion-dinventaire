<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $lowStock = Product::with(['category', 'supplier'])
            ->whereColumn('quantity', '<=', 'minimum_stock_level')
            ->orderBy('quantity')
            ->get();

        $byCategory = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as category, COUNT(products.id) as product_count, SUM(products.quantity) as total_quantity, SUM(products.quantity * products.price) as total_value')
            ->groupBy('categories.id', 'categories.name')
            ->get();

        $inventory = Product::query()
            ->selectRaw('SUM(quantity * price) as total_value, COUNT(*) as total_products, SUM(quantity) as total_quantity')
            ->first();

        $movementSummary = [
            'entries' => StockMovement::where('type', 'entry')->sum('quantity'),
            'exits' => StockMovement::where('type', 'exit')->sum('quantity'),
        ];

        return view('reports.index', compact('lowStock', 'byCategory', 'inventory', 'movementSummary'));
    }
}
