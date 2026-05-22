<?php

declare(strict_types=1);

namespace Src\Cart\Application\Update;

use Src\Cart\Application\Ports\CartRepositoryPort;

final class CartUpdater
{
    public function __construct(
        private readonly CartRepositoryPort $repository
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
