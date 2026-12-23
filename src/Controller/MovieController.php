<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\TMDBApiService;

final class MovieController extends AbstractController
{
    // 1. Afficher la liste des films
    #[Route('/movies', name: 'app_movie_index', methods: ['GET'])]
    public function index(): Response
    {
        $urlImageMoviePrefix = $_ENV['TMDB_URL_IMAGE_PREFIX'];
        $tmdbApiService = new TMDBApiService();

        $movies = $tmdbApiService->discovery();

        return $this->render('movie/index.html.twig', [
            'message' => 'Liste de tous les films',
            'movies' => $movies,
            'urlImageMoviePrefix' => $urlImageMoviePrefix,
        ]);
    }

    // 2. Afficher un film grâce à son identifiant
    #[Route('/movies/{id}', name: 'app_movie_show', methods: ['GET'])]
    public function show(int $id): Response
    {
        $urlImageMoviePrefix = $_ENV['TMDB_URL_IMAGE_PREFIX'];
        $tmdbApiService = new TMDBApiService();

        $movie = $tmdbApiService->searchById($id);

        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
            'urlImageMoviePrefix' => $urlImageMoviePrefix,
        ]);
        
    }

    // 3. Rechercher un film sur TMDB
    #[Route('/searchmovies', name: 'tmdb', methods: ['GET'])]
    public function searchTMDB(Request $request): Response
    {
        $term = $request->query->get('term', '');

        $urlImageMoviePrefix = $_ENV['TMDB_URL_IMAGE_PREFIX'];
        $tmdbApiService = new TMDBApiService();

        $movies = [];

        if ($term !== '') {
            $result = $tmdbApiService->search($term);
            $movies = $result['results'] ?? [];
        }

        return $this->render('movie/search.html.twig', [
            'movies' => $movies,
            'term' => $term,
            'urlImageMoviePrefix' => $urlImageMoviePrefix,
        ]);
    }
}
