<?php

declare(strict_types=1);

namespace App\DTO;

use App\Enum\WorkItemStatus;
use Symfony\Component\Validator\Constraints as Assert;

final class CreateWorkItemRequest
{
    public function __construct(
        #[Assert\NotBlank(message: 'Title is required')]
        #[Assert\Length(
            min: 3,
            max: 255,
            minMessage: 'Title must be at least {{ limit }} characters long',
            maxMessage: 'Title cannot be longer than {{ limit }} characters'
        )]
        public readonly string $title,
        
        #[Assert\NotNull]
        public readonly ?WorkItemStatus $status = WorkItemStatus::PENDING
    ) {}
}
