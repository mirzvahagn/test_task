<?php

declare(strict_types=1);

namespace App\Exception;

final class WorkItemNotFoundException extends \RuntimeException
{
    public function __construct(string $id)
    {
        parent::__construct(sprintf('Work item with ID "%s" not found', $id));
    }
}
