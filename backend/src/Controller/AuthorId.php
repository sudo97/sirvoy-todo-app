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
    $response = new JsonResponse([
      'author_id' => Uuid::v4()->toRfc4122()
    ]);

    $response->headers->set('Access-Control-Allow-Origin', '*');
    $response->headers->set('Access-Control-Allow-Credentials', 'true');
    $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
    $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Auth-Id');

    return $response;
  }
}