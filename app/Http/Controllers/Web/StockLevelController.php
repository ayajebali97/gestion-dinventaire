<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

/**
 * Vue « Stocks » : niveaux actuels par produit (quantité / seuil / alerte).
 */
class StockLevelController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['category', 'supplier'])
            ->orderBy('name')
            ->paginate(20);

        return view('stocks.index', compact('products'));
    }
}
