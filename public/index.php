<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

use Vilas\MovieRecommendationSystem\MovieRepository;

$movieRepository = new MovieRepository();
$genres = $movieRepository->getAllGenres();

if (!empty($_GET['genre'])) {

    $movies = $movieRepository->filterByGenre($_GET['genre']);

} elseif (!empty($_GET['search'])) {

    $movies = $movieRepository->searchMovieByTitle($_GET['search']);

} else {

    $movies = $movieRepository->getAllMovies();

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Recommendation System</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>

    <div class="logo">
        MovieFlix
    </div>

    <form class="search-box" method="GET">

        <input
            type="text"
            name="search"
            placeholder="Search movies..."
            value="<?= $_GET['search'] ?? '' ?>"
        >

        <button type="submit">Search</button>

    </form>

</header>

<div class="main-container">

    <aside class="sidebar">

        <h2>Filters</h2>

        <form method="GET">

            <label>Genre</label>

            <select name="genre">

                <option value="">All Genres</option>

                <?php foreach ($genres as $record): ?>

                    <?php $genre = $record->get('g'); ?>

                    <option
                        value="<?= $genre->getProperty('name') ?>"
                        <?= (($_GET['genre'] ?? '') == $genre->getProperty('name')) ? 'selected' : '' ?>
                    >
                        <?= $genre->getProperty('name') ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Director</label>

            <select>
                <option>All Directors</option>
            </select>

            <label>Actor</label>

            <select>
                <option>All Actors</option>
            </select>

            <label>Release Year</label>

            <select>
                <option>All Years</option>
            </select>

            <label>Language</label>

            <select>
                <option>All Languages</option>
            </select>

            <label>Country</label>

            <select>
                <option>All Countries</option>
            </select>

        <button type="submit" class="filter-btn">
            Apply Filters
        </button>

        </form>

    </aside>

    <section class="content">

        <div class="movie-container">

            <?php foreach($movies as $record): ?>

                <?php $movie = $record->get('m'); ?>

                <div class="movie-card">

                    <div class="poster">
                        Image
                    </div>

                    <div class="movie-info">

                        <h3><?= $movie->getProperty('title') ?></h3>

                        <p> Rating :
                            <?= $movie->getProperty('rating') ?>
                        </p>

                        <p>Year :
                            <?= $movie->getProperty('releaseYear') ?>
                        </p>

                        <a
                            href="movie.php?id=<?= $movie->getProperty('movieId') ?>"
                            class="btn">

                            View Details

                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

</div>

</body>