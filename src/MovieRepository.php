<?php

namespace Vilas\MovieRecommendationSystem;

class MovieRepository
{
    private $client;

    public function __construct()
    {
        $this->client = Neo4j::getClient();
    }


    public function getAllMovies($page = 1, $limit = 20)
    {
        $skip = ($page - 1) * $limit;

        $cypher = "
            MATCH (m:Movie)

            OPTIONAL MATCH (m)-[:HAS_GENRE]->(g:Genre)

            RETURN
                m,
                head(collect(g.name)) AS genre

            SKIP \$skip
            LIMIT \$limit
        ";

        return $this->client->run($cypher, [
            'skip' => $skip,
            'limit' => $limit
        ]);
    }

    public function getTotalMovies()
    {
        $cypher = "
            MATCH (m:Movie)
            RETURN count(m) AS total
        ";

        return $this->client->run($cypher);
    }

    public function getMovieById($movieId)
    {
        $cypher = "
                MATCH (m:Movie {movieId: \$movieId})

                OPTIONAL MATCH (d:Director)-[:DIRECTED]->(m)
                OPTIONAL MATCH (a:Actor)-[:ACTED_IN]->(m)
                OPTIONAL MATCH (m)-[:HAS_GENRE]->(g:Genre)
                OPTIONAL MATCH (m)-[:IN_LANGUAGE]->(l:Language)
                OPTIONAL MATCH (m)-[:MADE_IN]->(c:Country)

                RETURN
                    m,
                    collect(DISTINCT d.name) AS directors,
                    collect(DISTINCT a.name) AS actors,
                    collect(DISTINCT g.name) AS genres,
                    collect(DISTINCT l.name) AS languages,
                    collect(DISTINCT c.name) AS countries
            ";

        return $this->client->run($cypher, [
            'movieId' => (int) $movieId
        ]);
    }

    public function searchMovieByTitle($title, $page = 1, $limit = 20)
    {
        $skip = ($page - 1) * $limit;

        $cypher = "
            MATCH (m:Movie)

            WHERE
                toLower(m.title) = toLower(\$title)
                OR
                toLower(m.title) STARTS WITH toLower(\$title)

            OPTIONAL MATCH (m)-[:HAS_GENRE]->(g:Genre)

            RETURN
                m,
                head(collect(g.name)) AS genre

            ORDER BY
                CASE
                    WHEN toLower(m.title) = toLower(\$title)
                    THEN 0
                    ELSE 1
                END,
                m.rating DESC

            SKIP \$skip
            LIMIT \$limit
        ";

        return $this->client->run($cypher, [
            'title' => trim($title),
            'skip' => $skip,
            'limit' => $limit
        ]);
    }

    public function getSearchMovieCount($title)
    {
        $cypher = "
            MATCH (m:Movie)

            WHERE
                toLower(m.title) = toLower(\$title)
                OR
                toLower(m.title) STARTS WITH toLower(\$title)

            RETURN count(m) AS total
        ";

        return $this->client->run($cypher, [
            'title' => trim($title)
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

    public function getFilterData()
    {
        return [
            'genres' => $this->getAllGenres(),
            'directors' => $this->getAllDirectors(),
            'actors' => $this->getAllActors(),
            'years' => $this->getAllYears(),
            'languages' => $this->getAllLanguages(),
            'countries' => $this->getAllCountries()
        ];
    }

    public function filterMovies
    (
        $genre = '',
        $director = '',
        $actor = '',
        $year = '',
        $language = '',
        $country = '',
        $page = 1,
        $limit = 20
) {
        $cypher = "MATCH (m:Movie)\n";

        $params = [];
        $skip = ($page - 1) * $limit;

        if (!empty($genre)) {
            $cypher .= "
                MATCH (m)-[:HAS_GENRE]->(g:Genre {name:\$genre})
                ";
            $params['genre'] = $genre;
        }

        if (!empty($director)) {
            $cypher .= "
                MATCH (:Director {name:\$director})-[:DIRECTED]->(m)
                ";
            $params['director'] = $director;
        }

        if (!empty($actor)) {
            $cypher .= "
                MATCH (:Actor {name:\$actor})-[:ACTED_IN]->(m)
                ";
            $params['actor'] = $actor;
        }

        if (!empty($language)) {
            $cypher .= "
                MATCH (m)-[:IN_LANGUAGE]->(:Language {name:\$language})
                ";
            $params['language'] = $language;
        }

        if (!empty($country)) {
            $cypher .= "
                MATCH (m)-[:MADE_IN]->(:Country {name:\$country})
                ";
            $params['country'] = $country;
        }

        if (!empty($year)) {

            $cypher .= "
                WHERE m.releaseYear = \$year
                ";

            $params['year'] = (int) $year;
        }

        $cypher .= "
            WITH DISTINCT m

            OPTIONAL MATCH (m)-[:HAS_GENRE]->(g:Genre)

            RETURN
                m,
                head(collect(g.name)) AS genre

        ORDER BY m.rating DESC

        SKIP $skip
        LIMIT $limit

            ";

        $params['skip'] = $skip;
        $params['limit'] = $limit;

        return $this->client->run($cypher, $params);
    }

    public function getFilteredMovieCount(
        $genre = '',
        $director = '',
        $actor = '',
        $year = '',
        $language = '',
        $country = ''
    )
    {
        $cypher = "MATCH (m:Movie)\n";

        $params = [];

        if (!empty($genre)) {
            $cypher .= "
            MATCH (m)-[:HAS_GENRE]->(g:Genre {name:\$genre})
            ";
            $params['genre'] = $genre;
        }

        if (!empty($director)) {
            $cypher .= "
            MATCH (:Director {name:\$director})-[:DIRECTED]->(m)
            ";
            $params['director'] = $director;
        }

        if (!empty($actor)) {
            $cypher .= "
            MATCH (:Actor {name:\$actor})-[:ACTED_IN]->(m)
            ";
            $params['actor'] = $actor;
        }

        if (!empty($language)) {
            $cypher .= "
            MATCH (m)-[:IN_LANGUAGE]->(:Language {name:\$language})
            ";
            $params['language'] = $language;
        }

        if (!empty($country)) {
            $cypher .= "
            MATCH (m)-[:MADE_IN]->(:Country {name:\$country})
            ";
            $params['country'] = $country;
        }

        if (!empty($year)) {
            $cypher .= "
            WHERE m.releaseYear = \$year
            ";

            $params['year'] = (int)$year;
        }

        $cypher .= "
        RETURN count(DISTINCT m) AS total
        ";

        return $this->client->run($cypher, $params);
    }


}