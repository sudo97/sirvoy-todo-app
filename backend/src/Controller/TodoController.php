<?php

namespace App\Controller;

use App\Entity\Todo;
use App\Repository\TodoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/todos')]
class TodoController extends AbstractController
{
    private function getAuthorId(Request $request): ?UuidInterface
    {
        $authorId = $request->headers->get('X-Author-Id');
        if (!$authorId) {
            return null;
        }

        try {
            return Uuid::fromString($authorId);
        } catch (\InvalidArgumentException $e) {
            return null;
        }
    }

    private function returnUnauthorized(): JsonResponse
    {
        $response = new JsonResponse(
            ['error' => 'Unauthorized, you need to provide an identity'],
            Response::HTTP_UNAUTHORIZED
        );
        $this->addCorsHeaders($response);
        return $response;
    }

    private function createResponseWithCors($data, int $status = Response::HTTP_OK): JsonResponse
    {
        $response = new JsonResponse($data, $status);
        $this->addCorsHeaders($response);
        return $response;
    }

    private function addCorsHeaders(JsonResponse $response): void
    {
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Credentials', 'true');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Author-Id');
    }

    #[Route('', name: 'todo_list', methods: ['GET'])]
    public function index(Request $request, TodoRepository $todoRepository): JsonResponse
    {
        $authorId = $this->getAuthorId($request);

        if (!$authorId) {
            return $this->returnUnauthorized();
        }

        $todos = $todoRepository->findBy(['author_id' => $authorId]);

        $data = [];
        foreach ($todos as $todo) {
            $data[] = [
                'id' => $todo->getId(),
                'description' => $todo->getDescription(),
                'done' => $todo->isDone(),
            ];
        }

        return $this->createResponseWithCors($data);
    }

    #[Route('', name: 'todo_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $authorId = $this->getAuthorId($request);
        if (!$authorId) {
            return $this->returnUnauthorized();
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['description'])) {
            return $this->createResponseWithCors(
                ['error' => 'Description is required'],
                Response::HTTP_BAD_REQUEST
            );
        }

        $todo = new Todo();
        $todo->setDescription($data['description']);
        $todo->setDone(false);
        $todo->setAuthorId($authorId);

        $entityManager->persist($todo);
        $entityManager->flush();

        return $this->createResponseWithCors(
            [
                'id' => $todo->getId(),
                'description' => $todo->getDescription(),
                'done' => $todo->isDone(),
            ],
            Response::HTTP_CREATED
        );
    }

    #[Route('/{id}', name: 'todo_update', methods: ['PUT'])]
    public function update(
        Request $request,
        Todo $todo,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $authorId = $this->getAuthorId($request);
        if (!$authorId) {
            return $this->returnUnauthorized();
        }

        // Verify ownership - compare as strings to avoid object comparison issues
        if ((string) $todo->getAuthorId() !== (string) $authorId) {
            return $this->createResponseWithCors(
                ['error' => 'Todo not found'],
                Response::HTTP_NOT_FOUND
            );
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['description'])) {
            $todo->setDescription($data['description']);
        }

        if (isset($data['done'])) {
            $todo->setDone($data['done']);
        }

        $entityManager->flush();

        return $this->createResponseWithCors(
            [
                'id' => $todo->getId(),
                'description' => $todo->getDescription(),
                'done' => $todo->isDone(),
            ]
        );
    }

    #[Route('/{id}', name: 'todo_delete', methods: ['DELETE'])]
    public function delete(
        Request $request,
        Todo $todo,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $authorId = $this->getAuthorId($request);
        if (!$authorId) {
            return $this->returnUnauthorized();
        }

        // Verify ownership - compare as strings
        if ((string) $todo->getAuthorId() !== (string) $authorId) {
            return $this->createResponseWithCors(
                ['error' => 'Todo not found'],
                Response::HTTP_NOT_FOUND
            );
        }

        $entityManager->remove($todo);
        $entityManager->flush();

        return $this->createResponseWithCors(
            ['message' => 'Todo deleted successfully']
        );
    }

    #[Route('', name: 'todos_options', methods: ['OPTIONS'])]
    public function optionsTodos(): Response
    {
        $response = new Response();
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Credentials', 'true');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Author-Id');
        return $response;
    }

    #[Route('/{id}', name: 'signle_todos_options', methods: ['OPTIONS'])]
    public function singleTodoOptions(): Response
    {
        $response = new Response();
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Credentials', 'true');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Author-Id');
        return $response;
    }
}
