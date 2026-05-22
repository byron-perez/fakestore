<?php

declare(strict_types=1);

namespace Src\Product\Application\Read;

use Src\Product\Application\Ports\ProductRepositoryPort;

final class ProductFinder
{
    public function __construct(
        private readonly ProductRepositoryPort $repository
    ) {}

    /**
     * @param int $id
     * @return array<string, mixed>|null
     */
    public function __invoke(int $id): ?array
    {
        return $this->repository->findById($id);
    }
}
