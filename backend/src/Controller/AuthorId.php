<?php

namespace App\Controller;

use Symfony\Component\Uid\Uuid;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/author-id')]
class AuthorId extends AbstractController {
  #[Route('/new', name: 'new_author_id', methods: ['GET'])]
  public function newAuthorId() {
    return new JsonResponse([
      'author_id' => Uuid::v4()->toRfc4122()
    ]);
  }
}