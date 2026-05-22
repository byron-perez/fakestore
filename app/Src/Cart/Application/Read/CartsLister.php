<?php

declare(strict_types=1);

namespace Src\Cart\Application\Read;

use Src\Cart\Application\Ports\CartRepositoryPort;

final class CartsLister
{
    public function __construct(
        private readonly CartRepositoryPort $repository
    ) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function __invoke(): array
    {
        return $this->repository->findAll();
    }
}
