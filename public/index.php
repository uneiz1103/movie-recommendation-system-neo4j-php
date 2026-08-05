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

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$limit = 20;
$queryParams = $_GET;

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
        $country,
        $page,
        $limit
    );

    $totalMovies = $movieRepository
        ->getFilteredMovieCount(
            $genre,
            $director,
            $actor,
            $year,
            $language,
            $country
        )
        ->first()
        ->get('total');

} elseif (!empty($search)) {

    $movies = $movieRepository->searchMovieByTitle(
        $search,
        $page,
        $limit
    );

    $totalMovies = $movieRepository
        ->getSearchMovieCount($search)
        ->first()
        ->get('total');

} else {

    $movies = $movieRepository->getAllMovies(
        $page,
        $limit
    );

    $totalMovies = $movieRepository
        ->getTotalMovies()
        ->first()
        ->get('total');
}

$totalPages = ceil($totalMovies / $limit);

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

    <?php
        $startMovie = ($page - 1) * $limit + 1;
        $endMovie = min($page * $limit, $totalMovies);
        ?>

    <div class="pagination-container">

    <?php
    $startMovie = ($page - 1) * $limit + 1;
    $endMovie = min($page * $limit, $totalMovies);
    ?>

    <div class="results-info">
        <span>
            Showing <strong><?= $startMovie ?></strong>–
            <strong><?= $endMovie ?></strong>
            of
            <strong><?= $totalMovies ?></strong> movies
        </span>
    </div>

    <div class="pagination">

        <?php if ($page > 1): ?>

            <?php $queryParams['page'] = $page - 1; ?>

            <a class="page-btn"
                href="?<?= http_build_query($queryParams) ?>">
                ← Previous
            </a>

        <?php endif; ?>

        <?php
        $start = max(1, $page - 2);
        $end = min($totalPages, $page + 2);
        ?>

        <?php if ($start > 1): ?>

            <?php $queryParams['page'] = 1; ?>

            <a class="page-number"
               href="?<?= http_build_query($queryParams) ?>">
                1
            </a>

            <?php if ($start > 2): ?>
                <span class="dots">...</span>
            <?php endif; ?>

        <?php endif; ?>

        <?php for ($i = $start; $i <= $end; $i++): ?>

            <?php $queryParams['page'] = $i; ?>

            <a
                class="page-number <?= $i == $page ? 'active' : '' ?>"
                href="?<?= http_build_query($queryParams) ?>">
                <?= $i ?>
            </a>

        <?php endfor; ?>

        <?php if ($end < $totalPages): ?>

            <?php if ($end < $totalPages - 1): ?>
                <span class="dots">...</span>
            <?php endif; ?>

            <?php $queryParams['page'] = $totalPages; ?>

            <a class="page-number"
               href="?<?= http_build_query($queryParams) ?>">
                <?= $totalPages ?>
            </a>

        <?php endif; ?>

        <?php if ($page < $totalPages): ?>

            <?php $queryParams['page'] = $page + 1; ?>

            <a class="page-btn"
               href="?<?= http_build_query($queryParams) ?>">
                Next →
            </a>

        <?php endif; ?>

    </div>

</div>

</section>

</div>

</body>

</html>