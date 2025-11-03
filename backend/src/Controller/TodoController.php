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
use Symfony\Component\HttpFoundation\Cookie;

#[Route('/todos')]
class TodoController extends AbstractController
{
    private function getOrCreateAuthorId(Request $request): string
    {
        $authorId = $request->cookies->get('author_id');
        
        if (!$authorId) {
            $authorId = Uuid::v4()->toRfc4122();
        }
        
        return $authorId;
    }

    private function createResponseWithAuthorCookie($data, string $authorId): JsonResponse
    {
        $response = new JsonResponse($data);
        $response->headers->setCookie(
            new Cookie(
                'author_id', 
                $authorId, 
                time() + (365 * 24 * 3600), // 1 year
                '/',
                null,
                false,
                false,
                false,
                'lax'
            )
        );
        return $response;
    }

    #[Route('', name: 'todo_list', methods: ['GET'])]
    public function index(Request $request, TodoRepository $todoRepository): JsonResponse
    {
        $authorId = $this->getOrCreateAuthorId($request);
        $todos = $todoRepository->findBy(['author_id' => $authorId]);
        
        $data = [];
        foreach ($todos as $todo) {
            $data[] = [
                'id' => $todo->getId(),
                'description' => $todo->getDescription(),
                'done' => $todo->isDone(),
            ];
        }

        return $this->createResponseWithAuthorCookie($data, $authorId);
    }

    #[Route('', name: 'todo_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $authorId = $this->getOrCreateAuthorId($request);
        $data = json_decode($request->getContent(), true);

        if (!isset($data['description'])) {
            return $this->createResponseWithAuthorCookie(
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

        return $this->createResponseWithAuthorCookie(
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
        $authorId = $this->getOrCreateAuthorId($request);

        // Verify ownership
        if ($todo->getAuthorId() !== $authorId) {
            return $this->createResponseWithAuthorCookie(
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

        return $this->createResponseWithAuthorCookie(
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
        $authorId = $this->getOrCreateAuthorId($request);

        // Verify ownership
        if ($todo->getAuthorId() !== $authorId) {
            return $this->createResponseWithAuthorCookie(
                ['error' => 'Todo not found'],
                $authorId
            )->setStatusCode(Response::HTTP_NOT_FOUND);
        }

        $entityManager->remove($todo);
        $entityManager->flush();

        return $this->createResponseWithAuthorCookie(
            ['message' => 'Todo deleted successfully'],
            $authorId
        );
    }
}