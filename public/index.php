<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

use Vilas\MovieRecommendationSystem\MovieRepository;

$movieRepository = new MovieRepository();

echo "=============================\n";
echo " Movie Recommendation System \n";
echo "=============================\n";
echo "1. Show All Movies\n";
echo "2. Search Movie by Title\n";
echo "3. Search Movies by Genre\n";
echo "4. Search Movies by Actor\n";
echo "5. Search Movies by Director\n";
echo "6. Top Rated Movies\n";
echo "7. Latest Movies\n";
echo "0. Exit\n\n";

$choice = readline("Enter your choice: ");

switch ($choice) {

    case 1:
        $result = $movieRepository->getAllMovies();
        break;

    case 2:
        $title = readline("Enter movie title: ");
        $result = $movieRepository->searchMovieByTitle($title);
        break;

    case 3:
        $genre = readline("Enter genre: ");
        $result = $movieRepository->getMoviesByGenre($genre);
        break;

    case 4:
        $actor = readline("Enter actor: ");
        $result = $movieRepository->getMoviesByActor($actor);
        break;

    case 5:
        $director = readline("Enter director: ");
        $result = $movieRepository->getMoviesByDirector($director);
        break;

    case 6:
        $result = $movieRepository->getTopRatedMovies();
        break;

    case 7:
        $result = $movieRepository->getLatestMovies();
        break;

    case 0:
        exit("Goodbye!\n");

    default:
        exit("Invalid Choice!\n");
}

echo "\n=============================\n";

foreach ($result as $record) {

    $movie = $record->get('m');

    echo "Title : " . $movie->getProperty('title') . PHP_EOL;
    echo "Year  : " . $movie->getProperty('releaseYear') . PHP_EOL;
    echo "Rating: " . $movie->getProperty('rating') . PHP_EOL;

    echo "-----------------------------\n";
}