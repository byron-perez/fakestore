<?php

declare(strict_types=1);

namespace Src\Product\Application\Update;

use Src\Product\Application\Ports\ProductRepositoryPort;

final class ProductUpdater
{
    public function __construct(
        private readonly ProductRepositoryPort $repository
    ) {}

    /**
     * @param int $id
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function __invoke(int $id, array $data): array
    {
        return $this->repository->update($id, $data);
    }
}
