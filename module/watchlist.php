<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="css/profile.css">
</head>

<body>
    <?php
    include 'header.php';
    include '../database.php';
    include '../auth.php';

    $user_id = $_SESSION['userID'];

    $query = "SELECT movies.id, movies.title, movies.poster_img 
    FROM watchlist
    JOIN movies ON watchlist.movie_id = movies.id
    WHERE watchlist.user_id =$user_id
    ORDER BY watchlist.added_at DESC";
    $result = mysqli_query($con, $query);
    $watchlist_items = mysqli_fetch_all($result, MYSQLI_ASSOC);
    ?>
    <div class="container">
        <div class="sidebar">
            <h2>My Profile</h2>
            <ul>
                <li><a href="account.php">My Account</a></li>
                <li><a href="watchlist.php">My Watchlist</a></li>
                <li><a href="ratings.php">My Ratings</a></li>
                <li><a href="../sign_out.php">Sign Out</a></li>
            </ul>
        </div>
        <div class="rw-container">
            <div class="rw-section">
                <h2>My Watchlist</h2>
                <?php if (empty($watchlist_items)): ?>
                    <div class="rw-empty-section">
                        <div class="plus-icon">+</div>
                        <p>Your Watchlist is Empty</p>
                        <p>Add movies to your Watchlist to keep track of what you want to watch.</p>
                        <div class="rw-buttons">
                            <button onclick="window.location.href='browse_movies.php'">Browse Popular Movies</button>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="rw-movies">
                        <?php foreach ($watchlist_items as $movie): ?>
                            <div class="rw-movie-item">
                                <a href="movie_detail.php?id=<?php echo $movie['id']; ?>">
                                    <?php
                                    $movieId = $movie['id'];
                                    $poster = htmlspecialchars($movie['poster_img']);

                                    $tmdbImageUrl = 'https://image.tmdb.org/t/p/w200' . $poster;
                                    $localImageUrl = 'movie_img/' . basename($poster);

                                    // Check if local image exists
                                    if (file_exists($localImageUrl)) {
                                        $imageUrl = $localImageUrl;
                                    } else {
                                        $imageUrl = $tmdbImageUrl;
                                    }
                                    ?>
                                    <img src="<?php echo $imageUrl; ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>">
                                    <p><?php echo htmlspecialchars($movie['title']); ?></p>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>