<?php

declare(strict_types=1);

namespace Src\Cart\Application\Read;

use Src\Cart\Application\Ports\CartRepositoryPort;
use Src\Product\Application\Ports\ProductRepositoryPort;

/**
 * Caso de uso: Buscar un carrito por ID y componer los datos de sus productos.
 *
 * Este es el único caso de uso que cruza bounded contexts:
 * necesita CartRepositoryPort para obtener el carrito y
 * ProductRepositoryPort para resolver los datos de cada producto.
 */
final class CartFinder
{
    public function __construct(
        private readonly CartRepositoryPort $cartRepository,
        private readonly ProductRepositoryPort $productRepository
    ) {}

    /**
     * @param int $id
     * @return array<string, mixed>|null
     */
    public function __invoke(int $id): ?array
    {
        $cart = $this->cartRepository->findById($id);

        if ($cart === null) {
            return null;
        }

        // Componer datos completos: resolver cada productId con los datos del producto
        $enrichedProducts = [];
        foreach ($cart['products'] ?? [] as $cartProduct) {
            $productId = $cartProduct['productId'] ?? null;
            $quantity = $cartProduct['quantity'] ?? 1;

            $productData = $productId !== null
                ? $this->productRepository->findById((int) $productId)
                : null;

            $enrichedProducts[] = [
                'productId' => $productId,
                'quantity'  => $quantity,
                'product'   => $productData,
            ];
        }

        $cart['products'] = $enrichedProducts;

        return $cart;
    }
}
