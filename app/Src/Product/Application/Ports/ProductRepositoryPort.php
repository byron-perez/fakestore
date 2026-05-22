<?php

declare(strict_types=1);

namespace Src\Product\Application\Ports;

/**
 * Puerto del repositorio de productos.
 *
 * Define el contrato que debe cumplir cualquier adaptador (driven side)
 * que gestione la persistencia/recuperación de productos.
 */
interface ProductRepositoryPort
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array;

    /**
     * @param int $id
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array;

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function save(array $data): array;

    /**
     * @param int $id
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function update(int $id, array $data): array;

    /**
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool;
}
