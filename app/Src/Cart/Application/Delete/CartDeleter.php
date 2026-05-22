<?php

declare(strict_types=1);

namespace Src\Cart\Application\Delete;

use Src\Cart\Application\Ports\CartRepositoryPort;

final class CartDeleter
{
    public function __construct(
        private readonly CartRepositoryPort $repository
    ) {}

    public function __invoke(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
