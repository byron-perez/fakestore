<?php

declare(strict_types=1);

namespace Src\Product\Infrastructure\Adapters\Rest;

use Illuminate\Support\Facades\Http;
use Src\Product\Application\Ports\ProductRepositoryPort;

/**
 * Adaptador REST (driven side) que implementa el puerto de productos.
 *
 * Consume la FakeStoreAPI para las operaciones CRUD.
 */
final class RestProductRepository implements ProductRepositoryPort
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
        $response = Http::get("{$this->baseUrl}/products");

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
        $response = Http::get("{$this->baseUrl}/products/{$id}");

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
        $response = Http::post("{$this->baseUrl}/products", $data);

        return $response->json() ?? [];
    }

    /**
     * @inheritDoc
     */
    public function update(int $id, array $data): array
    {
        $response = Http::put("{$this->baseUrl}/products/{$id}", $data);

        return $response->json() ?? [];
    }

    /**
     * @inheritDoc
     */
    public function delete(int $id): bool
    {
        $response = Http::delete("{$this->baseUrl}/products/{$id}");

        return $response->successful();
    }
}
