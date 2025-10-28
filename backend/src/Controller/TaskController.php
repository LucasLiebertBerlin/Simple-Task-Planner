<?php

namespace App\Controller;

use App\Entity\Task;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/tasks')]
class TaskController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private ValidatorInterface $validator
    ) {
    }

    #[Route('', name: 'tasks_list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        try {
            $tasks = $this->entityManager->getRepository(Task::class)->findAll();
            
            $data = array_map(fn(Task $task) => $task->toArray(), $tasks);
            
            return new JsonResponse($data, Response::HTTP_OK);
        } catch (\Exception $e) {
            return new JsonResponse([
                'error' => 'Failed to retrieve tasks',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('', name: 'tasks_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                return new JsonResponse([
                    'error' => 'Invalid JSON',
                    'message' => json_last_error_msg()
                ], Response::HTTP_BAD_REQUEST);
            }

            $task = new Task();
            $task->setTitle($data['title'] ?? '');
            $task->setDescription($data['description'] ?? null);
            $task->setIsDone($data['isDone'] ?? false);

            if (isset($data['dueDate']) && $data['dueDate']) {
                try {
                    $dueDate = new \DateTime($data['dueDate']);
                    $task->setDueDate($dueDate);
                } catch (\Exception $e) {
                    return new JsonResponse([
                        'error' => 'Invalid date format',
                        'message' => 'dueDate must be a valid ISO 8601 date string'
                    ], Response::HTTP_BAD_REQUEST);
                }
            }

            $errors = $this->validator->validate($task);
            
            if (count($errors) > 0) {
                $errorMessages = [];
                foreach ($errors as $error) {
                    $errorMessages[$error->getPropertyPath()] = $error->getMessage();
                }
                
                return new JsonResponse([
                    'error' => 'Validation failed',
                    'violations' => $errorMessages
                ], Response::HTTP_BAD_REQUEST);
            }

            $this->entityManager->persist($task);
            $this->entityManager->flush();

            return new JsonResponse($task->toArray(), Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return new JsonResponse([
                'error' => 'Failed to create task',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/{id}', name: 'tasks_update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        try {
            $task = $this->entityManager->getRepository(Task::class)->find($id);

            if (!$task) {
                return new JsonResponse([
                    'error' => 'Task not found',
                    'message' => "Task with ID {$id} does not exist"
                ], Response::HTTP_NOT_FOUND);
            }

            $data = json_decode($request->getContent(), true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                return new JsonResponse([
                    'error' => 'Invalid JSON',
                    'message' => json_last_error_msg()
                ], Response::HTTP_BAD_REQUEST);
            }

            if (isset($data['title'])) {
                $task->setTitle($data['title']);
            }
            
            if (array_key_exists('description', $data)) {
                $task->setDescription($data['description']);
            }
            
            if (isset($data['isDone'])) {
                $task->setIsDone((bool) $data['isDone']);
            }

            if (array_key_exists('dueDate', $data)) {
                if ($data['dueDate']) {
                    try {
                        $dueDate = new \DateTime($data['dueDate']);
                        $task->setDueDate($dueDate);
                    } catch (\Exception $e) {
                        return new JsonResponse([
                            'error' => 'Invalid date format',
                            'message' => 'dueDate must be a valid ISO 8601 date string'
                        ], Response::HTTP_BAD_REQUEST);
                    }
                } else {
                    $task->setDueDate(null);
                }
            }

            $errors = $this->validator->validate($task);
            
            if (count($errors) > 0) {
                $errorMessages = [];
                foreach ($errors as $error) {
                    $errorMessages[$error->getPropertyPath()] = $error->getMessage();
                }
                
                return new JsonResponse([
                    'error' => 'Validation failed',
                    'violations' => $errorMessages
                ], Response::HTTP_BAD_REQUEST);
            }

            $this->entityManager->flush();

            return new JsonResponse($task->toArray(), Response::HTTP_OK);
        } catch (\Exception $e) {
            return new JsonResponse([
                'error' => 'Failed to update task',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/{id}', name: 'tasks_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        try {
            $task = $this->entityManager->getRepository(Task::class)->find($id);

            if (!$task) {
                return new JsonResponse([
                    'error' => 'Task not found',
                    'message' => "Task with ID {$id} does not exist"
                ], Response::HTTP_NOT_FOUND);
            }

            $this->entityManager->remove($task);
            $this->entityManager->flush();

            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        } catch (\Exception $e) {
            return new JsonResponse([
                'error' => 'Failed to delete task',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
