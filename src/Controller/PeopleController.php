<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PeopleController extends AbstractController
{
    // 1. Afficher la liste des personnes
    #[Route('/people', name: 'app_people_index',
        methods: ['GET'])]
    public function index(): Response
    {
        return $this->json([
            'message' => 'Liste des personnes'
        ]);
    }

    // 2. Afficher une personne
    #[Route('/people/{id}', name: 'app_people_show',
        requirements: ['id' => '\d+'],
        methods: ['GET'])]
    public function show(int $id): Response
    {
        return $this->json([
            'message' => 'Détail de la personne',
            'id' => $id
        ]);
    }

    // 3. Ajouter une personne
    #[Route('/people/new', name: 'app_people_new',
        methods: ['GET', 'POST'])]
    public function new(): Response
    {
        return $this->json([
            'message' => 'Ajouter une personne'
        ]);
    }

    // 4. Modifier une personne
    #[Route('/people/{id}/edit', name: 'app_people_edit',
        requirements: ['id' => '\d+'],
        methods: ['GET', 'POST'])]
    public function edit(int $id): Response
    {
        return $this->json([
            'message' => 'Modifier une personne',
            'id' => $id
        ]);
    }

    // 5. Supprimer une personne
    #[Route('/people/{id}', name: 'app_people_delete',
        requirements: ['id' => '\d+'],
        methods: ['POST'])]
    public function delete(int $id): Response
    {
        return $this->json([
            'message' => 'Supprimer une personne',
            'id' => $id
        ]);
    }
}

