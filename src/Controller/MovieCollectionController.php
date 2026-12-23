<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MovieCollectionController extends AbstractController
{
    #[Route('/movie/collection', name: 'app_movie_collection')]
    public function index(): Response
    {
        return $this->render('movie_collection/index.html.twig', [
            'controller_name' => 'MovieCollectionController',
        ]);
    }
}
