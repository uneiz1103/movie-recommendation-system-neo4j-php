# Movie Recommendation System

A movie recommendation web application built with **PHP** and **Neo4j** that demonstrates graph database modeling, Cypher queries, and relationship-based data retrieval.

Unlike traditional relational databases, this project uses Neo4j to model movies, actors, directors, genres, languages, and countries as connected nodes, making relationship traversal simple and efficient.

---

## Features

- Search movies by title
- Filter movies by:
  - Genre
  - Director
  - Actor
  - Release Year
  - Language
  - Country
- View complete movie details
- Relationship-based graph queries using Cypher
- Optimized Neo4j queries
- Responsive movie listing interface

---

## Technology Stack

| Technology | Purpose |
|------------|---------|
| PHP 8 | Backend |
| Neo4j | Graph Database |
| Cypher | Query Language |
| Laudis Neo4j PHP Client | Neo4j Driver |
| HTML5 | Frontend |
| CSS3 | Styling |
| Composer | Dependency Management |

---

## Graph Data Model

The application models movie data as a graph.

```
(:Movie)

(:Director)-[:DIRECTED]->(:Movie)

(:Actor)-[:ACTED_IN]->(:Movie)

(:Movie)-[:HAS_GENRE]->(:Genre)

(:Movie)-[:IN_LANGUAGE]->(:Language)

(:Movie)-[:MADE_IN]->(:Country)
```

This graph structure enables efficient traversal between related entities without complex SQL joins.

---

## Project Structure

```
Movie-Recommendation-System/

public/
│
├── index.php
├── movie.php
└── css/
    └── style.css

src/
├── Config.php
├── Neo4j.php
└── MovieRepository.php

vendor/

composer.json

.env
```

---

## Installation

Clone the repository.

```bash
git clone https://github.com/your-username/Movie-Recommendation-System.git
```

Move into the project.

```bash
cd Movie-Recommendation-System
```

Install dependencies.

```bash
composer install
```

Create a `.env` file.

```env
NEO4J_URI=bolt://127.0.0.1:7687
NEO4J_USERNAME=neo4j
NEO4J_PASSWORD=your_password
NEO4J_DATABASE=neo4j
```

Start the PHP development server.

```bash
php -S localhost:8000 -t public
```

Open:

```
http://localhost:8000
```

---

## Neo4j

This project uses Neo4j as the primary database.

Important Cypher operations used include:

- MATCH
- OPTIONAL MATCH
- WHERE
- RETURN
- ORDER BY
- LIMIT
- COLLECT
- DISTINCT

Indexes are created on frequently queried properties to improve lookup performance.

---

## Search

Movie search supports:

- Exact title matching
- Prefix matching

Exact matches are prioritized over partial matches.

Example:

Searching for

```
Movie 12
```

returns

```
Movie 12
Movie 120
Movie 121
Movie 122
```

with the exact title appearing first.

---

## Filtering

Movies can be filtered using any combination of:

- Genre
- Director
- Actor
- Release Year
- Language
- Country

Filtering is performed using dynamically generated Cypher queries instead of large conditional queries, reducing unnecessary graph traversals.

---

## Performance Optimizations

- Singleton Neo4j client connection
- Indexed lookup properties
- Dynamic Cypher query generation
- Reduced relationship traversal
- Limited search results
- Reused repository methods

---

## Future Improvements

- Recommendation engine
- Similar movies
- Pagination
- User authentication
- Watchlist
- Movie ratings
- Poster integration
- Full-text search
- Docker support

---

## License

This project is available under the MIT License.