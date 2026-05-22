<?php

declare(strict_types=1);

namespace Src\Product\Application\Delete;

use Src\Product\Application\Ports\ProductRepositoryPort;

final class ProductDeleter
{
    public function __construct(
        private readonly ProductRepositoryPort $repository
    ) {}

    public function __invoke(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
