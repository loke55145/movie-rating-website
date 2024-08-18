<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/movie.css">
</head>

<?php
include 'header.php';
include '../database.php';

$searchQuery = isset($_GET['query']) ? trim($_GET['query']) : '';

if ($searchQuery) {
  $sql = "SELECT id, title, poster_img AS poster, rating FROM movies WHERE title LIKE '%" . mysqli_real_escape_string($con, $searchQuery) . "%' LIMIT 15"; // Limit search results to 15
  $result = mysqli_query($con, $sql);

  if (mysqli_num_rows($result) > 0) {
    echo "<h2>Search Results for '" . htmlspecialchars($searchQuery) . "'</h2>";
    echo "<div class='movie-list'>";

    while ($movie = mysqli_fetch_assoc($result)) {
      $rating = $movie['rating'];

      // Convert rating to stars
      $fullStars = floor($rating / 2);
      $halfStar = ($rating - $fullStars >= 1) ? 1 : 0;
      $emptyStars = 5 - $fullStars - $halfStar;

      $stars = '';
      for ($i = 0; $i < $fullStars; $i++) {
        $stars .= '<span class="star filled">&#9733;</span>';
      }
      if ($halfStar) {
        $stars .= '<span class="star filled">&#9734;</span>';
      }
      for ($i = 0; $i < $emptyStars; $i++) {
        $stars .= '<span class="star">&#9733;</span>';
      }

      $movieId = $movie['id'];
      $poster = htmlspecialchars($movie['poster']);

      $tmdbImageUrl = 'https://image.tmdb.org/t/p/w200' . htmlspecialchars($movie['poster']);
      $localImageUrl = 'movie_img/' . htmlspecialchars(basename($movie['poster']));

      echo '<div class="movie-item">';
      echo '<a href="movie_detail.php?id=' . $movieId . '"><img src="' . $tmdbImageUrl . '" alt="' . htmlspecialchars($movie['title']) . ' Poster" onerror="this.onerror=null; this.src=\'' . $localImageUrl . '\'"></a>';
      echo '<h2 class="movie-title">' . htmlspecialchars($movie['title']) . '</h2>';
      echo '<p class="movie-rating">Rating: ' . htmlspecialchars($movie['rating']) . '</p>';
      echo '<div class="star-rating">' . $stars . '</div>';
      echo '<br>';
      // Remove delete button for search results
      // echo '<a href="delete_movie.php?id=' . $movieId . '" class="delete-btn" onclick="return confirm(\'Are you sure you want to delete this movie?\')">Delete</a>';
      echo '</div>';
    }

    echo "</div>";
  } else {
    echo "<p>No movies found for '" . htmlspecialchars($searchQuery) . "'</p>";
  }
}
?>