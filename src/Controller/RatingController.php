<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RatingController extends AbstractController
{
    // 1. Afficher toutes les notes
    #[Route('/ratings', name: 'app_rating_index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->json([
            'message' => 'Liste des notes'
        ]);
    }

    // 2. Afficher une note selon son ID
    #[Route('/rating/{id}', name: 'app_rating_show',
        requirements: ['id' => '\d+'],
        methods: ['GET'])]
    public function show(int $id): Response
    {
        return $this->json([
            'message' => 'Détail de la note',
            'id' => $id
        ]);
    }

    // 3. Ajouter une note
    #[Route('/rating/new', name: 'app_rating_new',
        methods: ['GET', 'POST'])]
    public function new(): Response
    {
        return $this->json([
            'message' => 'Ajouter une note'
        ]);
    }

    // 4. Modifier une note
    #[Route('/rating/{id}/edit', name: 'app_rating_edit',
        requirements: ['id' => '\d+'],
        methods: ['GET', 'POST'])]
    public function edit(int $id): Response
    {
        return $this->json([
            'message' => 'Modifier une note',
            'id' => $id
        ]);
    }

    // 5. Supprimer une note
    #[Route('/rating/{id}', name: 'app_rating_delete',
        requirements: ['id' => '\d+'],
        methods: ['POST'])]
    public function delete(int $id): Response
    {
        return $this->json([
            'message' => 'Supprimer une note',
            'id' => $id
        ]);
    }
}

