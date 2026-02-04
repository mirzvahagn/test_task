<?php

declare(strict_types=1);

namespace App\DTO;

use App\Entity\WorkItem;
use App\Enum\WorkItemStatus;

final class WorkItemResponse
{
    public function __construct(
        public readonly string $id,
        public readonly string $title,
        public readonly WorkItemStatus $status,
        public readonly \DateTimeImmutable $createdAt,
        public readonly \DateTimeImmutable $updatedAt
    ) {}
    
    public static function fromEntity(WorkItem $workItem): self
    {
        return new self(
            id: $workItem->getId()->toRfc4122(),
            title: $workItem->getTitle(),
            status: $workItem->getStatus(),
            createdAt: $workItem->getCreatedAt(),
            updatedAt: $workItem->getUpdatedAt()
        );
    }
    
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'status' => $this->status->value,
            'createdAt' => $this->createdAt->format(\DateTimeInterface::ATOM),
            'updatedAt' => $this->updatedAt->format(\DateTimeInterface::ATOM),
        ];
    }
}
