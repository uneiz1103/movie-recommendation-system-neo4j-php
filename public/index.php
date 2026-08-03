<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

use Vilas\MovieRecommendationSystem\MovieRepository;

$movieRepository = new MovieRepository();

$filters = $movieRepository->getFilterData();


$genres = $filters['genres'];
$directors = $filters['directors'];

$actors = $filters['actors'];
$years = $filters['years'];

$languages = $filters['languages'];
$countries = $filters['countries'];

$search = $_GET['search'] ?? '';
$genre = $_GET['genre'] ?? '';
$director = $_GET['director'] ?? '';

$actor = $_GET['actor'] ?? '';
$year = $_GET['year'] ?? '';

$language = $_GET['language'] ?? '';
$country = $_GET['country'] ?? '';

if (
    !empty($genre) ||
    !empty($director) ||
    !empty($actor) ||
    !empty($year) ||
    !empty($language) ||
    !empty($country)
) {

    $movies = $movieRepository->filterMovies(
        $genre,
        $director,
        $actor,
        $year,
        $language,
        $country
    );


} elseif (!empty($search)) {

    $movies = $movieRepository->searchMovieByTitle($search);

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
        🎬 MovieFlix
    </div>

    <form class="search-box" method="GET">

        <input
            type="text"
            name="search"
            placeholder="Search movies..."
            value="<?= htmlspecialchars($search) ?>"
        >

        <button type="submit">
            Search
        </button>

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

                    <?php $g = $record->get('g'); ?>

                    <option
                        value="<?= $g->getProperty('name') ?>"
                        <?= ($genre == $g->getProperty('name')) ? 'selected' : '' ?>
                    >
                        <?= $g->getProperty('name') ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Director</label>

            <select name="director">

                <option value="">All Directors</option>

                <?php foreach ($directors as $record): ?>

                    <?php $d = $record->get('d'); ?>

                    <option
                        value="<?= $d->getProperty('name') ?>"
                        <?= ($director == $d->getProperty('name')) ? 'selected' : '' ?>
                    >
                        <?= $d->getProperty('name') ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Actor</label>

            <select name="actor">

                <option value="">All Actors</option>

                <?php foreach ($actors as $record): ?>

                    <?php $a = $record->get('a'); ?>

                    <option
                        value="<?= $a->getProperty('name') ?>"
                        <?= ($actor == $a->getProperty('name')) ? 'selected' : '' ?>
                    >
                        <?= $a->getProperty('name') ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Release Year</label>

            <select name="year">

                <option value="">All Years</option>

                <?php foreach ($years as $record): ?>

                    <option
                        value="<?= $record->get('year') ?>"
                        <?= ($year == $record->get('year')) ? 'selected' : '' ?>
                    >
                        <?= $record->get('year') ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Language</label>

            <select name="language">

                <option value="">All Languages</option>

                <?php foreach ($languages as $record): ?>

                    <?php $l = $record->get('l'); ?>

                    <option
                        value="<?= $l->getProperty('name') ?>"
                        <?= ($language == $l->getProperty('name')) ? 'selected' : '' ?>
                    >
                        <?= $l->getProperty('name') ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Country</label>

            <select name="country">

                <option value="">All Countries</option>

                <?php foreach ($countries as $record): ?>

                    <?php $c = $record->get('c'); ?>

                    <option
                        value="<?= $c->getProperty('name') ?>"
                        <?= ($country == $c->getProperty('name')) ? 'selected' : '' ?>
                    >
                        <?= $c->getProperty('name') ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <a href="index.php" class="reset-btn">
                Reset Filters
            </a>

            <button type="submit" class="filter-btn">
                Apply Filters
            </button>

        </form>

    </aside>

    <section class="content">

    <div class="movie-container">

        <?php foreach ($movies as $record): ?>

            <?php
                $movie = $record->get('m');
                $genre = $record->get('genre');
            ?>

            <div class="movie-card">

                <div class="poster">

                    <span class="movie-rating">
                        ⭐ <?= $movie->getProperty('rating') ?>
                    </span>

                    🎬

                </div>

                <div class="movie-info">

                    <h3><?= htmlspecialchars($movie->getProperty('title')) ?></h3>

                    <p>
                        📅 <?= $movie->getProperty('releaseYear') ?>
                    </p>

                    <span class="genre-badge">
                        <?= htmlspecialchars($genre) ?>
                    </span>

                    <br>

                    <a
                        href="movie.php?id=<?= (int)$movie->getProperty('movieId') ?>"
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

</html>