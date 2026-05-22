<?php

declare(strict_types=1);

namespace Src\Cart\Infrastructure\Adapters\Rest;

use Illuminate\Support\Facades\Http;
use Src\Cart\Application\Ports\CartRepositoryPort;

/**
 * Adaptador REST (driven side) que implementa el puerto de carritos.
 *
 * Consume la FakeStoreAPI para las operaciones CRUD.
 * Maneja la asimetría de campos: el payload envía "id", la respuesta devuelve "productId".
 */
final class RestCartRepository implements CartRepositoryPort
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.fakestoreapi.base_url'), '/');
    }

    /**
     * @inheritDoc
     */
    public function findAll(): array
    {
        $response = Http::get("{$this->baseUrl}/carts");

        if ($response->failed()) {
            return [];
        }

        return $response->json() ?? [];
    }

    /**
     * @inheritDoc
     */
    public function findById(int $id): ?array
    {
        $response = Http::get("{$this->baseUrl}/carts/{$id}");

        if ($response->failed()) {
            return null;
        }

        return $response->json();
    }

    /**
     * @inheritDoc
     */
    public function save(array $data): array
    {
        // La API espera: { "userId": int, "products": [{ "id": int }] }
        $payload = $this->formatPayload($data);

        $response = Http::post("{$this->baseUrl}/carts", $payload);

        return $response->json() ?? [];
    }

    /**
     * @inheritDoc
     */
    public function update(int $id, array $data): array
    {
        $payload = $this->formatPayload($data);

        $response = Http::put("{$this->baseUrl}/carts/{$id}", $payload);

        return $response->json() ?? [];
    }

    /**
     * @inheritDoc
     */
    public function delete(int $id): bool
    {
        $response = Http::delete("{$this->baseUrl}/carts/{$id}");

        return $response->successful();
    }

    /**
     * Formatea el payload para envío.
     * Convierte "productId" → "id" si es necesario (asimetría de la API).
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function formatPayload(array $data): array
    {
        if (isset($data['products']) && is_array($data['products'])) {
            $data['products'] = array_map(function (array $product): array {
                // Si viene como "productId", convertir a "id" para el payload
                if (isset($product['productId']) && !isset($product['id'])) {
                    $product['id'] = $product['productId'];
                    unset($product['productId']);
                }
                return $product;
            }, $data['products']);
        }

        return $data;
    }
}
