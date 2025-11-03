<?php

namespace App\Controller;

use App\Entity\Todo;
use App\Repository\TodoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

#[Route('/todos')]
class TodoController extends AbstractController
{
    private function getAuthorId(Request $request): ?Uuid
    {
        return Uuid::fromString($request->headers->get('X-Author-Id'));
    }

    private function returnUnauthorized()
    {
        $response = new JsonResponse(
            ['error' => 'Unauthorized, you need to provide an identity'],
            Response::HTTP_UNAUTHORIZED
        );
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Credentials', 'true');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, x-author-id');

        return $response;
    }

    // TODO remove unused argument
    private function createResponseWithCors($data, string $authorId): JsonResponse
    {
        $response = new JsonResponse($data);
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Credentials', 'true');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, x-author-id');

        return $response;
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

        return $this->createResponseWithCors($data, $authorId);
    }

    #[Route('', name: 'todo_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $authorId = $this->getAuthorId($request);
        if (!$authorId) {
            return this->returnUnauthorized();
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['description'])) {
            return $this->createResponseWithCors(
                ['error' => 'Description is required'],
                $authorId
            )->setStatusCode(Response::HTTP_BAD_REQUEST);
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
            $authorId
        )->setStatusCode(Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'todo_update', methods: ['PUT'])]
    public function update(
        Request $request,
        Todo $todo,
        EntityManagerInterface $entityManager,
        TodoRepository $todoRepository
    ): JsonResponse {
        $authorId = $this->getAuthorId($request);
        if (!$authorId) {
            return this->returnUnauthorized();
        }

        // Verify ownership
        if ($todo->getAuthorId() !== $authorId) {
            return $this->createResponseWithCors(
                ['error' => 'Todo not found'],
                $authorId
            )->setStatusCode(Response::HTTP_NOT_FOUND);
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
            ],
            $authorId
        );
    }

    #[Route('/{id}', name: 'todo_delete', methods: ['DELETE'])]
    public function delete(
        Request $request,
        Todo $todo,
        EntityManagerInterface $entityManager,
        TodoRepository $todoRepository
    ): JsonResponse {
        $authorId = $this->getAuthorId($request);
        if (!$authorId) {
            return this->returnUnauthorized();
        }

        // Verify ownership
        if ($todo->getAuthorId() !== $authorId) {
            return $this->createResponseWithCors(
                ['error' => 'Todo not found'],
                $authorId
            )->setStatusCode(Response::HTTP_NOT_FOUND);
        }

        $entityManager->remove($todo);
        $entityManager->flush();

        return $this->createResponseWithCors(
            ['message' => 'Todo deleted successfully'],
            $authorId
        );
    }

    #[Route('', name: 'todos_options', methods: ['OPTIONS'])]
    public function optionsTodos(): Response
    {
        $response = new Response();
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Credentials', 'true');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, x-author-id');
        return $response;
    }
}