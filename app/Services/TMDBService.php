<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class TMDBService
{
    protected Client $client;
    protected string $apiKey;
    protected string $baseUrl = 'https://api.themoviedb.org/3/';

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'timeout' => 10,
            'verify' => false, // Disable SSL verification for development
            // TODO: Set 'verify' => true for production and ensure CA certificates are properly configured
        ]);
        $this->apiKey = config('services.tmdb.api_key', env('TMDB_API_KEY'));
    }

    public function searchMovies(string $query, int $page = 1): array
    {
        try {
            $response = $this->client->get('search/movie', [
                'query' => [
                    'api_key' => $this->apiKey,
                    'query' => $query,
                    'page' => $page,
                    'language' => 'en-US',
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            return $data;
        } catch (RequestException $e) {
            return ['error' => 'Failed to search movies: ' . $e->getMessage()];
        }
    }

    public function getMovieDetails(int $movieId): array
    {
        try {
            $response = $this->client->get("movie/{$movieId}", [
                'query' => [
                    'api_key' => $this->apiKey,
                    'language' => 'en-US',
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            return $data;
        } catch (RequestException $e) {
            return ['error' => 'Failed to get movie details: ' . $e->getMessage()];
        }
    }

    public function getPopularMovies(int $page = 1): array
    {
        try {
            $response = $this->client->get('movie/popular', [
                'query' => [
                    'api_key' => $this->apiKey,
                    'page' => $page,
                    'language' => 'en-US',
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            return $data;
        } catch (RequestException $e) {
            return ['error' => 'Failed to get popular movies: ' . $e->getMessage()];
        }
    }

    public function getTrendingMovies(string $timeWindow = 'week', int $page = 1): array
    {
        try {
            $response = $this->client->get("trending/movie/{$timeWindow}", [
                'query' => [
                    'api_key' => $this->apiKey,
                    'page' => $page,
                    'language' => 'en-US',
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            return $data;
        } catch (RequestException $e) {
            return ['error' => 'Failed to get trending movies: ' . $e->getMessage()];
        }
    }
}