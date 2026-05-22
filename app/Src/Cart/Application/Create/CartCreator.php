<?php

declare(strict_types=1);

namespace Src\Cart\Application\Create;

use Src\Cart\Application\Ports\CartRepositoryPort;

final class CartCreator
{
    public function __construct(
        private readonly CartRepositoryPort $repository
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
