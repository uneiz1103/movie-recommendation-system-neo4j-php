<?php

namespace Vilas\MovieRecommendationSystem;

class MovieRepository
{
    private $client;

    public function __construct()
    {
        $this->client = Neo4j::getClient();
    }

    public function getAllMovies()
    {
        $cypher = "
            MATCH (m:Movie)
            RETURN m
            LIMIT 20
        ";

        return $this->client->run($cypher);
    }

    public function getMovieById($movieId)
    {
        $cypher = "
            MATCH (m:Movie {movieId: \$movieId})
            RETURN m
        ";

        return $this->client->run($cypher, [
            'movieId' => (int)$movieId
        ]);
    }

    public function searchMovieByTitle($title)
    {
    $cypher = "
        MATCH (m:Movie)
        WHERE toLower(m.title) CONTAINS toLower(\$title)
        RETURN m
        ORDER BY m.rating DESC
    ";

    return $this->client->run($cypher, [
        'title' => $title
    ]);
    }

    public function getMoviesByGenre($genre)
    {
        $cypher = "
            MATCH (m:Movie)-[:HAS_GENRE]->(g:Genre)
            WHERE toLower(g.name) = toLower(\$genre)
            RETURN m
        ";

        return $this->client->run($cypher, [
            'genre' => $genre
        ]);
    }

    public function getMoviesByActor($actor)
    {
        $cypher = "
            MATCH (a:Actor)-[:ACTED_IN]->(m:Movie)
            WHERE toLower(a.name) CONTAINS toLower(\$actor)
            RETURN m
        ";

        return $this->client->run($cypher, [
            'actor' => $actor
        ]);
    }

    public function getMoviesByDirector($director)
    {
        $cypher = "
            MATCH (d:Director)-[:DIRECTED]->(m:Movie)
            WHERE toLower(d.name) CONTAINS toLower(\$director)
            RETURN m
        ";

        return $this->client->run($cypher, [
            'director' => $director
        ]);
    }

    public function getTopRatedMovies($limit = 10)
    {
        $cypher = "
            MATCH (m:Movie)
            RETURN m
            ORDER BY m.rating DESC
            LIMIT \$limit
        ";

        return $this->client->run($cypher, [
            'limit' => (int)$limit
        ]);
    }

    public function getLatestMovies($limit = 10)
    {
        $cypher = "
            MATCH (m:Movie)
            RETURN m
            ORDER BY m.releaseYear DESC
            LIMIT \$limit
        ";

        return $this->client->run($cypher, [
            'limit' => (int)$limit
        ]);
    }

    public function getAllGenres()
    {
        $cypher = "
            MATCH (g:Genre)
            RETURN g
            ORDER BY g.name
        ";

        return $this->client->run($cypher);
    }

    public function filterByGenre($genre)
    {
        $cypher = "
            MATCH (m:Movie)-[:HAS_GENRE]->(g:Genre)
            WHERE g.name = \$genre
            RETURN m
            ORDER BY m.rating DESC
        ";

        return $this->client->run($cypher, [
            'genre' => $genre
        ]);
    }
}