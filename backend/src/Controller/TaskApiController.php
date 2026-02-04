<?php

declare(strict_types=1);

namespace App\Controller;

use App\DTO\CreateWorkItemRequest;
use App\DTO\UpdateWorkItemRequest;
use App\Enum\WorkItemStatus;
use App\Service\WorkItemService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/tasks', name: 'api_tasks_')]
final class TaskApiController extends AbstractController
{
    public function __construct(
        private readonly WorkItemService $workItemService,
        private readonly ValidatorInterface $validator
    ) {}

    #[Route('', name: 'list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 10);
        $search = $request->query->get('search');

        if ($page < 1) {
            $page = 1;
        }

        if ($limit < 1 || $limit > 100) {
            $limit = 10;
        }

        $result = $this->workItemService->searchWorkItems($page, $limit, $search);
        
        return $this->json($result->toArray());
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->json([
                'error' => [
                    'status_code' => Response::HTTP_BAD_REQUEST,
                    'message' => 'Invalid JSON'
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        $status = isset($data['status']) 
            ? WorkItemStatus::tryFrom($data['status']) 
            : WorkItemStatus::PENDING;

        if (isset($data['status']) && !$status) {
            return $this->json([
                'error' => [
                    'status_code' => Response::HTTP_BAD_REQUEST,
                    'message' => 'Invalid status value'
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        $dto = new CreateWorkItemRequest(
            title: $data['title'] ?? '',
            status: $status
        );

        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[$error->getPropertyPath()] = $error->getMessage();
            }
            
            return $this->json(
                ['errors' => $errorMessages],
                Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }

        $workItem = $this->workItemService->createWorkItem($dto);

        return $this->json(
            ['data' => $workItem->toArray()],
            Response::HTTP_CREATED
        );
    }

    #[Route('/{id}', name: 'update', methods: ['PUT'])]
    public function update(string $id, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->json([
                'error' => [
                    'status_code' => Response::HTTP_BAD_REQUEST,
                    'message' => 'Invalid JSON'
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        $status = null;
        if (isset($data['status'])) {
            $status = WorkItemStatus::tryFrom($data['status']);
            if (!$status) {
                return $this->json([
                    'error' => [
                        'status_code' => Response::HTTP_BAD_REQUEST,
                        'message' => 'Invalid status value'
                    ]
                ], Response::HTTP_BAD_REQUEST);
            }
        }

        $dto = new UpdateWorkItemRequest(
            title: $data['title'] ?? null,
            status: $status
        );

        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[$error->getPropertyPath()] = $error->getMessage();
            }
            
            return $this->json(
                ['errors' => $errorMessages],
                Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }

        $workItem = $this->workItemService->updateWorkItem($id, $dto);

        if (!$workItem) {
            return $this->json([
                'error' => [
                    'status_code' => Response::HTTP_NOT_FOUND,
                    'message' => 'Work item not found'
                ]
            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json(['data' => $workItem->toArray()]);
    }

    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(string $id): JsonResponse
    {
        $deleted = $this->workItemService->deleteWorkItem($id);

        if (!$deleted) {
            return $this->json([
                'error' => [
                    'status_code' => Response::HTTP_NOT_FOUND,
                    'message' => 'Work item not found'
                ]
            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json(
            ['message' => 'Work item deleted successfully'],
            Response::HTTP_OK
        );
    }
}
