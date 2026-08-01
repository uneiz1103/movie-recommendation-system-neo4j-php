<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

use Vilas\MovieRecommendationSystem\MovieRepository;

$movieRepository = new MovieRepository();

$id = $_GET['id'] ?? 0;

$movie = $movieRepository->getMovieById($id)->first()->get('m');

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

<div class="container">

    <h1><?= $movie->getProperty('title') ?></h1>

    <br>

    <p><strong>Rating:</strong> <?= $movie->getProperty('rating') ?></p>

    <p><strong>Release Year:</strong> <?= $movie->getProperty('releaseYear') ?></p>

    <p><strong>Runtime:</strong> <?= $movie->getProperty('runtimeMin') ?> Minutes</p>

</div>

</body>

</html>