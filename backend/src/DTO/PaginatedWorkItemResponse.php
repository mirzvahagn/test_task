<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class PaginatedWorkItemResponse
{
    public function __construct(
        public array $data,
        public int $currentPage,
        public int $itemsPerPage,
        public int $totalItems,
        public int $totalPages
    ) {}

    public function toArray(): array
    {
        return [
            'data' => $this->data,
            'meta' => [
                'currentPage' => $this->currentPage,
                'itemsPerPage' => $this->itemsPerPage,
                'totalItems' => $this->totalItems,
                'totalPages' => $this->totalPages,
            ]
        ];
    }
}
