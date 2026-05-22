<?php

declare(strict_types=1);

namespace Src\Product\Application\Read;

use Src\Product\Application\Ports\ProductRepositoryPort;

final class ProductsLister
{
    public function __construct(
        private readonly ProductRepositoryPort $repository
    ) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function __invoke(): array
    {
        return $this->repository->findAll();
    }
}
