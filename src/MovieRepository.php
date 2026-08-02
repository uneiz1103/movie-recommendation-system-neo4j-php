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

    public function getAllDirectors()
    {
        $cypher = "
            MATCH (d:Director)
            RETURN d
            ORDER BY d.name
        ";

        return $this->client->run($cypher);
    }

    public function getAllActors()
        {
            $cypher = "
                MATCH (a:Actor)
                RETURN a
                ORDER BY a.name
            ";

            return $this->client->run($cypher);
        }

        public function getAllYears()
        {
            $cypher = "
                MATCH (m:Movie)
                RETURN DISTINCT m.releaseYear AS year
                ORDER BY year DESC
            ";

            return $this->client->run($cypher);
        }

        public function getAllLanguages()
        {
            $cypher = "
                MATCH (l:Language)
                RETURN l
                ORDER BY l.name
            ";

            return $this->client->run($cypher);
        }

        public function getAllCountries()
        {
            $cypher = "
                MATCH (c:Country)
                RETURN c
                ORDER BY c.name
            ";

            return $this->client->run($cypher);
        }

        public function filterByDirector($director)
        {
            $cypher = "
                MATCH (d:Director)-[:DIRECTED]->(m:Movie)
                WHERE d.name = \$director
                RETURN m
                ORDER BY m.rating DESC
            ";

            return $this->client->run($cypher, [
                'director' => $director
            ]);
        }

        public function filterMovies(
            $genre = '',
            $director = '',
            $actor = '',
            $year = '',
            $language = '',
            $country = ''
        )
        {
            $cypher = "
                MATCH (m:Movie)

                WHERE (\$year = '' OR m.releaseYear = toInteger(\$year))

                WITH m

                OPTIONAL MATCH (m)-[:HAS_GENRE]->(g:Genre)
                OPTIONAL MATCH (d:Director)-[:DIRECTED]->(m)
                OPTIONAL MATCH (a:Actor)-[:ACTED_IN]->(m)
                OPTIONAL MATCH (m)-[:IN_LANGUAGE]->(l:Language)
                OPTIONAL MATCH (m)-[:MADE_IN]->(c:Country)

                WITH DISTINCT
                    m,
                    collect(DISTINCT g.name) AS genres,
                    collect(DISTINCT d.name) AS directors,
                    collect(DISTINCT a.name) AS actors,
                    collect(DISTINCT l.name) AS languages,
                    collect(DISTINCT c.name) AS countries

                WHERE
                    (\$genre = '' OR \$genre IN genres)
                AND (\$director = '' OR \$director IN directors)
                AND (\$actor = '' OR \$actor IN actors)
                AND (\$language = '' OR \$language IN languages)
                AND (\$country = '' OR \$country IN countries)

                RETURN m
                ORDER BY m.rating DESC
            ";

            return $this->client->run($cypher, [
                'genre' => $genre,
                'director' => $director,
                'actor' => $actor,
                'year' => $year,
                'language' => $language,
                'country' => $country
            ]);
        }
}