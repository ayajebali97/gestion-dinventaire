<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StockLedgerService
{
    /**
     * Normalise le type de mouvement (FR/EN, entrée/sortie, etc.).
     */
    public function normalizeType(string $type): string
    {
        $t = mb_strtolower(trim($type));

        return match ($t) {
            'entry', 'entree', 'entrée', 'in', 'e' => 'entry',
            'exit', 'sortie', 'out', 's' => 'exit',
            default => throw new InvalidArgumentException(
                'Type de mouvement invalide. Utilisez : entry, exit, entree ou sortie.'
            ),
        };
    }

    /**
     * Applique un mouvement en base : verrouillage ligne produit, incrément SQL, puis écriture du mouvement.
     */
    public function applyMovement(
        int $productId,
        string $type,
        int $quantity,
        ?int $supplierId = null,
        ?string $reason = null
    ): StockMovement {
        if ($quantity < 1) {
            throw new InvalidArgumentException('La quantité doit être au moins 1.');
        }

        $typeNorm = $this->normalizeType($type);

        return DB::transaction(function () use ($productId, $typeNorm, $quantity, $supplierId, $reason) {
            /** @var Product $product */
            $product = Product::query()
                ->whereKey($productId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($typeNorm === 'entry') {
                $product->increment('quantity', $quantity);
            } else {
                if ($product->quantity < $quantity) {
                    throw new InvalidArgumentException(
                        'Stock insuffisant. Disponible : ' . $product->quantity
                    );
                }
                $product->decrement('quantity', $quantity);
            }

            return StockMovement::create([
                'product_id' => $productId,
                'supplier_id' => $supplierId,
                'type' => $typeNorm,
                'quantity' => $quantity,
                'reason' => $reason,
            ]);
        });
    }

    public function addEntry(int $productId, int $quantity, ?int $supplierId = null, ?string $reason = null): StockMovement
    {
        return $this->applyMovement($productId, 'entry', $quantity, $supplierId, $reason ?? 'Entrée stock');
    }

    public function addExit(int $productId, int $quantity, ?string $reason = null): StockMovement
    {
        return $this->applyMovement($productId, 'exit', $quantity, null, $reason ?? 'Sortie stock');
    }
}
