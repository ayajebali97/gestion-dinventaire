<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'price', 'quantity', 'minimum_stock_level', 'category_id'];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
        'minimum_stock_level' => 'integer',
    ];

    /**
     * Relation: Un produit appartient à une catégorie
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relation: Un produit a plusieurs fournisseurs
     */
    public function suppliers(): BelongsToMany
    {
        return $this->belongsToMany(Supplier::class, 'product_supplier')
                    ->withPivot('supply_price')
                    ->withTimestamps();
    }

    /**
     * Relation: Un produit a plusieurs mouvements de stock
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Vérifie si le stock est en dessous du niveau minimum
     */
    public function isLowStock(): bool
    {
        return $this->quantity < $this->minimum_stock_level;
    }

    /**
     * Récupère les produits avec stock faible
     */
    public static function lowStockProducts()
    {
        return self::whereRaw('quantity < minimum_stock_level')->get();
    }
}
