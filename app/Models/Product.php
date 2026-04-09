<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'minimum_stock_level',
        'category_id',
        'supplier_id',
    ];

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
     * Fournisseur principal du produit (optionnel)
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Mouvements de stock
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
        return $this->quantity <= $this->minimum_stock_level;
    }

    /**
     * Alerte stock faible (égal ou sous le seuil minimum).
     */
    public static function lowStockProducts()
    {
        return self::with(['category', 'supplier'])
            ->whereColumn('quantity', '<=', 'minimum_stock_level')
            ->get();
    }

    public static function lowStockCount(): int
    {
        return self::query()->whereColumn('quantity', '<=', 'minimum_stock_level')->count();
    }

    public static function outOfStockCount(): int
    {
        return self::query()->where('quantity', '<=', 0)->count();
    }

    /**
     * Affichage prix en dinar tunisien (DT).
     */
    public static function formatDinar(float|string|int|null $amount): string
    {
        return number_format((float) $amount, 2, ',', ' ') . ' DT';
    }

    public function getPriceDtAttribute(): string
    {
        return self::formatDinar($this->price);
    }
}
