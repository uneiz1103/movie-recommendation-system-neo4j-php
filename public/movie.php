<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

use Vilas\MovieRecommendationSystem\MovieRepository;

$movieRepository = new MovieRepository();

$id = $_GET['id'] ?? 0;

$result = $movieRepository->getMovieById($id)->first();

$movie = $result->get('m');
$directors = $result->get('directors');
$actors = $result->get('actors');
$genres = $result->get('genres');
$languages = $result->get('languages');
$countries = $result->get('countries');

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $movie->getProperty('title') ?></title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <div class="movie-details-container">

        <div class="movie-header">

            <div class="movie-poster">
                🎬
            </div>

            <div class="movie-title-section">

                <h1><?= $movie->getProperty('title') ?></h1>

                <div class="movie-meta">

                    <span class="rating-badge">
                        ⭐ <?= $movie->getProperty('rating') ?>
                    </span>

                    <span>
                        📅 <?= $movie->getProperty('releaseYear') ?>
                    </span>

                    <span>
                        ⏱ <?= $movie->getProperty('runtimeMin') ?> min
                    </span>

                </div>

            </div>

        </div>

        <div class="details-grid">

            <div class="detail-card">

                <h3>🎬 Director</h3>

                <p><?= implode(', ', iterator_to_array($directors)) ?></p>

            </div>

            <div class="detail-card">

                <h3>👤 Actors</h3>

                <p><?= implode(', ', iterator_to_array($actors)) ?></p>

            </div>

            <div class="detail-card">

                <h3>🎭 Genre</h3>

                <p><?= implode(', ', iterator_to_array($genres)) ?></p>

            </div>

            <div class="detail-card">

                <h3>🌐 Language</h3>

                <p><?= implode(', ', iterator_to_array($languages)) ?></p>

            </div>

            <div class="detail-card">

                <h3>🌍 Country</h3>

                <p><?= implode(', ', iterator_to_array($countries)) ?></p>

            </div>

        </div>

        <div style="margin-top:40px;">

            <a href="index.php" class="btn">
                ← Back to Movies
            </a>

        </div>

    </div>

</body>