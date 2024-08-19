<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="css/movie.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <?php include '../database.php'; ?>

    <main>
        <h1>Movie List</h1>
        <div class="movie-list">
            <?php
            /*
            // Sample movie data
            $movies = [
                ['id' => 1, 'poster' => 'poster1.jpg', 'title' => 'Movie 1', 'rating' => '★★★★☆'],
                ['id' => 2, 'poster' => 'poster2.jpg', 'title' => 'Movie 2', 'rating' => '★★★☆☆'],
                ['id' => 3, 'poster' => 'poster3.jpg', 'title' => 'Movie 3', 'rating' => '★★★★★'],
                ['id' => 4, 'poster' => 'poster4.jpg', 'title' => 'Movie 4', 'rating' => '★★☆☆☆'],
                ['id' => 5, 'poster' => 'poster5.jpg', 'title' => 'Movie 5', 'rating' => '★★★★☆'],
                ['id' => 6, 'poster' => 'poster6.jpg', 'title' => 'Movie 6', 'rating' => '★★★☆☆'],
                ['id' => 7, 'poster' => 'poster7.jpg', 'title' => 'Movie 7', 'rating' => '★★☆☆☆'],
                ['id' => 8, 'poster' => 'poster8.jpg', 'title' => 'Movie 8', 'rating' => '★★★★★'],
                ['id' => 9, 'poster' => 'poster9.jpg', 'title' => 'Movie 9', 'rating' => '★★★★☆'],
                ['id' => 10, 'poster' => 'poster10.jpg', 'title' => 'Movie 10', 'rating' => '★★★☆☆'],
                ['id' => 11, 'poster' => 'poster11.jpg', 'title' => 'Movie 11', 'rating' => '★★★★☆'],
                ['id' => 12, 'poster' => 'poster12.jpg', 'title' => 'Movie 12', 'rating' => '★★★★★'],
            ];
            */

            $moviesPerPage = 15;
            //$totalMovies = count($movies);
            //$totalPages = ceil($totalMovies / $moviesPerPage);


            //$currentMovies = array_slice($movies, $start, $moviesPerPage);

            $totalMoviesQuery = "SELECT COUNT(*) as total FROM movies";
            $totalMoviesResult = mysqli_query($con, $totalMoviesQuery);
            $totalMoviesRow = mysqli_fetch_assoc($totalMoviesResult);
            $totalMovies = $totalMoviesRow['total'];

            // Calculate the total number of pages
            $totalPages = ceil($totalMovies / $moviesPerPage);
            $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $currentPage = max(1, min($currentPage, $totalPages));
            $start = ($currentPage - 1) * $moviesPerPage;

            $sql = "SELECT id, title, poster_img AS poster, rating FROM movies LIMIT $moviesPerPage OFFSET $start";
            $result = mysqli_query($con, $sql);
            $movies = mysqli_fetch_all($result, MYSQLI_ASSOC);

            foreach ($movies as $movie) {

                $rating = $movie['rating'];

                // Convert rating to stars (out of 5)
                $fullStars = floor($rating); // Number of full stars
                $halfStar = ($rating - $fullStars >= 0.5) ? 1 : 0; // Check if there's a half star
                $emptyStars = 5 - $fullStars - $halfStar; // Remaining empty stars

                // Generate star elements
                $stars = '';
                for ($i = 0; $i < $fullStars; $i++) {
                    $stars .= '<span class="star filled">&#9733;</span>'; // Full star
                }
                if ($halfStar) {
                    $stars .= '<span class="star half">&#9734;</span>'; // Half star
                }
                for ($i = 0; $i < $emptyStars; $i++) {
                    $stars .= '<span class="star">&#9733;</span>'; // Empty star
                }

                $movieId = $movie['id'];
                $poster = htmlspecialchars($movie['poster']);

                $tmdbImageUrl = 'https://image.tmdb.org/t/p/w200' . htmlspecialchars($movie['poster']);
                $localImageUrl = 'movie_img/' . htmlspecialchars(basename($movie['poster']));

                // Output the image
                //                 echo '<img src="' . $tmdbImageUrl . '" alt="' . htmlspecialchars($movie['title']) . ' Poster" onerror="this.onerror=null; this.src=\'' . $localImageUrl . '\'">';
                //                 echo '<a href="movie_detail.php?id=' . $movieId . '" class="movie-item">';
                //                 //echo '<img src="' . $imageUrl . '" alt="Movie Poster">';
                //                 echo '<h2 class="movie-title">' . htmlspecialchars($movie['title']) . '</h2>';
                //                 echo '<p class="movie-rating">Rating: ' . htmlspecialchars($movie['rating']) . '</p>';
                //                 echo '<div class="star-rating">' . $stars . '</div>';
                //                 echo '</a>';
                //echo '<a><img src="' . $tmdbImageUrl . '" alt="' . htmlspecialchars($movie['title']) . ' Poster" onerror="this.onerror=null; this.src=\'' . $localImageUrl . '\'"></a>'; 

                echo '<div class="movie-item">';
                echo '<a href="movie_detail.php?id=' . $movieId . '"><img src="' . $tmdbImageUrl . '" alt="' . htmlspecialchars($movie['title']) . ' Poster" onerror="this.onerror=null; this.src=\'' . $localImageUrl . '\'"></a>';
                echo '<h2 class="movie-title">' . htmlspecialchars($movie['title']) . '</h2>';
                echo '<p class="movie-rating">Rating: ' . htmlspecialchars($movie['rating']) . '</p>';
                echo '<div class="star-rating">' . $stars . '</div>';
                echo '<br>';
                if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
                    echo '<a href="delete_movie.php?id=' . $movieId . '" class="delete-btn" onclick="return confirm(\'Are you sure you want to delete this movie?\')">Delete</a>';
                }
                echo '</div>';
            }
            ?>
        </div>

        <div class="pagination">
            <?php if ($currentPage > 1) : ?>
                <a href="?page=<?= $currentPage - 1 ?>" class="page-btn">Previous</a>
            <?php else : ?>
                <span class="page-btn disabled">Previous</span>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                <?php if ($i == $currentPage) : ?>
                    <span class="page-btn current"><?= $i ?></span>
                <?php else : ?>
                    <a href="?page=<?= $i ?>" class="page-btn"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages) : ?>
                <a href="?page=<?= $currentPage + 1 ?>" class="page-btn">Next</a>
            <?php else : ?>
                <span class="page-btn disabled">Next</span>
            <?php endif; ?>
        </div>
    </main>
</body>

</html>