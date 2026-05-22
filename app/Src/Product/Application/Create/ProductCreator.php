<?php

declare(strict_types=1);

namespace Src\Product\Application\Create;

use Src\Product\Application\Ports\ProductRepositoryPort;

final class ProductCreator
{
    public function __construct(
        private readonly ProductRepositoryPort $repository
    ) {}

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function __invoke(array $data): array
    {
        return $this->repository->save($data);
    }
}
