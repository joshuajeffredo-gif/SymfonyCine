<?php
namespace App\Service;

class TMDBApiService
{
    private string $TMDBApiKey; // Clé API pour accéder à l'API TMDB.
    private string $TMDBToken; // Jeton d'accès pour l'API TMDB.

    public function __construct() // Initialise les attributs avec les valeurs des variables d'environnement.
    {
        $this->TMDBApiKey = $_ENV['TMDB_API_KEY'];
        $this->TMDBToken = $_ENV['TMDB_TOKEN'];
        
    }

    public function search(string $term): array //Recherche des films à partir d'un terme.
    {
        // 1. Appel à l'API
        $ch = curl_init();

        // Endpoint
        $endpoint = "https://api.themoviedb.org/3/search/movie?api_key=" . $this->TMDBApiKey . "&query=" . urlencode($term) . "&language=fr";

        // Option curl
        curl_setopt_array($ch, [
            CURLOPT_URL => $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . $this->TMDBToken,
                "accept: application/json"
            ],
        ]);

        $resultat_curl = curl_exec($ch);

        // 2. On transforme le résultat de cURL en un objet JSON utilisable
        $json = json_decode ( $resultat_curl );

        return json_decode($resultat_curl, true);   
    }
    
    public function searchById(int $id): array  //Recherche un film par son identifiant.
    {
        // 1. Appel à l'API
        $ch = curl_init();

        // Endpoint
        $endpoint = "https://api.themoviedb.org/3/movie/". $id . "?api_key=" . $this->TMDBApiKey . "&language=fr";

        // Option curl
        curl_setopt_array($ch, [
            CURLOPT_URL => $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . $this->TMDBToken,
                "accept: application/json"
            ],
        ]);

        $resultat_curl = curl_exec($ch);
        // 2. On transforme le résultat de cURL en un objet JSON utilisable
        return json_decode($resultat_curl, true);
    }


    public function discovery(): array //Découvre des films (sans paramètre).
    {
        // 1. Appel à l'API
        $ch = curl_init();

        // Endpoint
        $endpoint = "https://api.themoviedb.org/3/discover/movie?api_key=" . $this->TMDBApiKey . "&query=" . "&language=fr";

        curl_setopt_array($ch, [
            CURLOPT_URL => $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . $this->TMDBToken,
                "accept: application/json"
            ],
        ]);

        $resultat_curl = curl_exec($ch);

         // 2. On transforme le résultat de cURL en un objet JSON utilisable
        $json = json_decode ( $resultat_curl );
        //
        return $json->results;
    }
}