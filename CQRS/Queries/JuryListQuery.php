<?php

declare(strict_types=1);

namespace App\CQRS\Queries;

final readonly class JuryListQuery
{
    public function __construct(
        public int $page = 1,
        public int $perPage = 20,
        /** @var int[]|null */
        public ?array $categoryIds = null,
        /** @var int[]|null */
        public ?array $typeIds = null,
        /** @var int[]|null */
        public ?array $yearIds = null,
    ) {
    }
}

