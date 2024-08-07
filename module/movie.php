<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="css/movie.css">
</head>

<body>
    <?php include 'index.php'; ?>

    <main>
        <h1>Movie List</h1>
        <div class="movie-list">
            <?php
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

            $moviesPerPage = 30;
            $totalMovies = count($movies);
            $totalPages = ceil($totalMovies / $moviesPerPage);
            $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $currentPage = max(1, min($currentPage, $totalPages));
            $start = ($currentPage - 1) * $moviesPerPage;
            $currentMovies = array_slice($movies, $start, $moviesPerPage);

            foreach ($currentMovies as $movie) {
                $movieId = $movie['id']; // Make sure you have a unique identifier for each movie
                echo '<a href="movie_detail.php?id=' . $movieId . '" class="movie-item">';
                echo '<img src="' . $movie['poster'] . '" alt="' . $movie['title'] . ' Poster">';
                echo '<h2 class="movie-title">' . $movie['title'] . '</h2>';
                echo '<p class="movie-rating">Rating: ' . $movie['rating'] . '</p>';
                echo '</a>';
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