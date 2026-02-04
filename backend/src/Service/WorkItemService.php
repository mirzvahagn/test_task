<?php

declare(strict_types=1);

namespace App\Service;

use App\DTO\CreateWorkItemRequest;
use App\DTO\PaginatedWorkItemResponse;
use App\DTO\UpdateWorkItemRequest;
use App\DTO\WorkItemResponse;
use App\Entity\WorkItem;
use App\Repository\WorkItemRepository;
use Symfony\Component\Uid\Uuid;

final readonly class WorkItemService
{
    public function __construct(
        private WorkItemRepository $repository
    ) {}

    public function getPaginatedWorkItems(int $page = 1, int $limit = 10): PaginatedWorkItemResponse
    {
        $workItems = $this->repository->findPaginated($page, $limit);
        $totalItems = $this->repository->countAll();
        $totalPages = (int) ceil($totalItems / $limit);

        $data = array_map(
            fn(WorkItem $item) => WorkItemResponse::fromEntity($item)->toArray(),
            $workItems
        );

        return new PaginatedWorkItemResponse(
            data: $data,
            currentPage: $page,
            itemsPerPage: $limit,
            totalItems: $totalItems,
            totalPages: $totalPages
        );
    }

    public function searchWorkItems(int $page = 1, int $limit = 10, ?string $search = null): PaginatedWorkItemResponse
    {
        $workItems = $this->repository->findPaginatedWithSearch($page, $limit, $search);
        $totalItems = $this->repository->countWithSearch($search);
        $totalPages = (int) ceil($totalItems / $limit);

        $data = array_map(
            fn(WorkItem $item) => WorkItemResponse::fromEntity($item)->toArray(),
            $workItems
        );

        return new PaginatedWorkItemResponse(
            data: $data,
            currentPage: $page,
            itemsPerPage: $limit,
            totalItems: $totalItems,
            totalPages: $totalPages
        );
    }

    public function getAllWorkItems(): array
    {
        $workItems = $this->repository->findAllOrdered();
        
        return array_map(
            fn(WorkItem $item) => WorkItemResponse::fromEntity($item),
            $workItems
        );
    }

    public function getWorkItemById(string $id): ?WorkItemResponse
    {
        try {
            $uuid = Uuid::fromString($id);
        } catch (\InvalidArgumentException $e) {
            return null;
        }
        
        $workItem = $this->repository->findByUuid($uuid);
        
        return $workItem ? WorkItemResponse::fromEntity($workItem) : null;
    }

    public function createWorkItem(CreateWorkItemRequest $request): WorkItemResponse
    {
        $workItem = new WorkItem();
        $workItem->setTitle($request->title);
        $workItem->setStatus($request->status);
        
        $this->repository->save($workItem);
        
        return WorkItemResponse::fromEntity($workItem);
    }

    public function updateWorkItem(string $id, UpdateWorkItemRequest $request): ?WorkItemResponse
    {
        try {
            $uuid = Uuid::fromString($id);
        } catch (\InvalidArgumentException $e) {
            return null;
        }
        
        $workItem = $this->repository->findByUuid($uuid);
        
        if (!$workItem) {
            return null;
        }
        
        if ($request->hasTitle()) {
            $workItem->setTitle($request->title);
        }
        
        if ($request->hasStatus()) {
            $workItem->setStatus($request->status);
        }
        
        $this->repository->save($workItem);
        
        return WorkItemResponse::fromEntity($workItem);
    }

    public function deleteWorkItem(string $id): bool
    {
        try {
            $uuid = Uuid::fromString($id);
        } catch (\InvalidArgumentException $e) {
            return false;
        }
        
        $workItem = $this->repository->findByUuid($uuid);
        
        if (!$workItem) {
            return false;
        }
        
        $this->repository->remove($workItem);
        
        return true;
    }
}
