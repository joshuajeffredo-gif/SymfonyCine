<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MovieLoverController extends AbstractController
{
    // 1. Afficher les MovieLovers
    #[Route('/movielovers', name: 'app_movie_lover_index',
        methods: ['GET'])]
    public function index(): Response
    {
        return $this->json([
            'message' => 'Liste des MovieLovers'
        ]);
    }

    // 2. Afficher un MovieLover
    #[Route('/movielover/{id}', name: 'app_movie_lover_show',
        requirements: ['id' => '\d+'],
        methods: ['GET'])]
    public function show(int $id): Response
    {
        return $this->json([
            'message' => 'Détail du MovieLover',
            'id' => $id
        ]);
    }

    // 3. Ajouter un MovieLover
    #[Route('/movielover/new', name: 'app_movie_lover_new',
        methods: ['GET', 'POST'])]
    public function new(): Response
    {
        return $this->json([
            'message' => 'Ajouter un MovieLover'
        ]);
    }

    // 4. Modifier un MovieLover
    #[Route('/movielover/{id}/edit', name: 'app_movie_lover_edit',
        requirements: ['id' => '\d+'],
        methods: ['GET', 'POST'])]
    public function edit(int $id): Response
    {
        return $this->json([
            'message' => 'Modifier un MovieLover',
            'id' => $id
        ]);
    }

    // 5. Supprimer un MovieLover
    #[Route('/movielover/{id}', name: 'app_movie_lover_delete',
        requirements: ['id' => '\d+'],
        methods: ['POST'])]
    public function delete(int $id): Response
    {
        return $this->json([
            'message' => 'Supprimer un MovieLover',
            'id' => $id
        ]);
    }
}

