<?php

declare(strict_types=1);

namespace App\DTO;

use App\Enum\WorkItemStatus;
use Symfony\Component\Validator\Constraints as Assert;

final class UpdateWorkItemRequest
{
    public function __construct(
        #[Assert\Length(
            min: 3,
            max: 255,
            minMessage: 'Title must be at least {{ limit }} characters long',
            maxMessage: 'Title cannot be longer than {{ limit }} characters'
        )]
        public readonly ?string $title = null,
        
        public readonly ?WorkItemStatus $status = null
    ) {}
    
    public function hasTitle(): bool
    {
        return $this->title !== null;
    }
    
    public function hasStatus(): bool
    {
        return $this->status !== null;
    }
}
