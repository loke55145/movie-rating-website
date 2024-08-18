<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="css/movie_detail.css">
</head>

<body>
<?php 
    include 'index.php'; 
    include '../database.php'; 

    // Get movie ID from the URL
    $movie_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    // Fetch movie details from the database
    $sql = "SELECT * FROM movies WHERE id = $movie_id";
    $result = mysqli_query($con, $sql);
    $movie = mysqli_fetch_assoc($result);

    // Ensure the movie exists
    if (!$movie) {
        echo '<p>Movie not found.</p>';
        exit;
    }

    $release_date = $movie['release_date'];
    $date = new DateTime($release_date);
    $year = $date->format('Y');
    ?>

    <main>

        <div class="movie-header">
        <h1><?php echo htmlspecialchars($movie['title']); ?><span> 
            (<?php echo htmlspecialchars($year); ?>)</span></h1>
        </div>

        <div class="movie-container">
            <div class="movie-poster">
            <?php

                $poster = htmlspecialchars($movie['poster_img']);

                $tmdbImageUrl = 'https://image.tmdb.org/t/p/w200' . htmlspecialchars($movie['poster_img']);
                $localImageUrl = 'movie_img/' . htmlspecialchars(basename($movie['poster_img']));
                echo '<img src="' . $tmdbImageUrl . '" alt="' . htmlspecialchars($movie['title']) . ' Poster" onerror="this.onerror=null; this.src=\'' . $localImageUrl . '\'">';
            ?>
            </div>

            <div class="movie-info">
                <h2>Movie Details</h2>
                <p><strong>Director:</strong><?php echo htmlspecialchars($movie['director']); ?></p>
                <p><strong>Cast:</strong><?php echo htmlspecialchars($movie['cast']); ?></p>
                <p><strong>Genre:</strong><?php echo htmlspecialchars($movie['genre']); ?></p>
                <p><strong>Country/Region:</strong><?php echo htmlspecialchars($movie['country']); ?></p>
                <p><strong>Language:</strong><?php echo htmlspecialchars($movie['language']); ?></p>
                <p><strong>Release Date:</strong><?php echo htmlspecialchars($movie['release_date']); ?></p>
                <p><strong>Length:</strong><?php echo htmlspecialchars($movie['runtime']); ?> minutes</p>
                <br><a href="edit_movie.php?id=<?php echo $movie['id']; ?>">Edit Movie</a></br>
            </div>

            <div class="movie-rating">
                <h2>Average Rating</h2>
                <p><?php echo htmlspecialchars($movie['rating'])/2; ?> out of 5</p>

                <div class="rating-breakdown">
                    <p>5 stars: 60%</p>
                    <p>4 stars: 25%</p>
                    <p>3 stars: 10%</p>
                    <p>2 stars: 3%</p>
                    <p>1 star: 2%</p>
                </div>
            </div>
        </div>

        <div class="movie-synopsis">
            <h2>Synopsis</h2>
            <p><?php echo htmlspecialchars($movie['synopsis']); ?></p>
        </div>

        <div class="actions">
            <form action="bookmark.php" method="POST">
                <input type="hidden" name="movie_id" value="<?php echo $movie_id; ?>">
                <button type="submit" name="bookmark">Bookmark</button>
            </form>
            <!-- <?php if ($is_author) : ?>
                <div class="movie-actions">
                    <a href="edit_movie.php?id=<?php echo $movie_id; ?>" class="btn">Edit Movie</a>
                    <a href="delete_movie.php?id=<?php echo $movie_id; ?>" class="btn">Delete Movie</a>
                </div>
            <?php endif; ?> -->
        </div>

        <div class="discussion-section">
            <div class="discussion-header">
                <h2>Discussion</h2>
                <button class="add-discussion-button" onclick="window.location.href='add_discussion.php';">
                    Add Discussion
                </button>
            </div>
            <div class="discussion-list">
                <div class="discussion-item" onclick="window.location.href='discussion.php';">
                    <h3>Discussion 1</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
                <div class="discussion-item" onclick="window.location.href='discussion.php';">
                    <h3>Discussion 2</h3>
                    <p>Phasellus imperdiet, nulla non pharetra feugiat, sapien felis gravida libero.</p>
                </div>
                <div class="discussion-item" onclick="window.location.href='discussion.php';">
                    <h3>Discussion 3</h3>
                    <p>Curabitur vitae eros ut massa posuere interdum.</p>
                </div>
            </div>
        </div>

        <div class="movie-detail">
            <div class="comments-section">
                <h2>Comments & Ratings</h2>
                <div class="comment-form">
                    <div class="rating-input">
                        <label for="rating">Rating:</label>
                        <select id="rating" name="rating">
                            <option value="5">5 Stars</option>
                            <option value="4">4 Stars</option>
                            <option value="3">3 Stars</option>
                            <option value="2">2 Stars</option>
                            <option value="1">1 Star</option>
                        </select>
                    </div>
                    <textarea placeholder="Write a comment..."></textarea>
                    <button>Submit</button>
                </div>
                <div class="comments-list">
                    <div class="single-comment">
                        <div class="comment-header">
                            <div class="user-info">
                                User1 | August 7, 2024
                            </div>
                            <div class="comment-actions">
                                <a href="#">edit</a> | <a href="#">delete</a>
                            </div>
                        </div>
                        <p>This is a comment.</p>
                        <p><strong>Rating:</strong> ★★★★☆</p>
                    </div>
                    <div class="single-comment">
                        <div class="comment-header">
                            <div class="user-info">
                                User2 | August 6, 2024
                            </div>
                            <div class="comment-actions">
                                <a href="#">edit</a> | <a href="#">delete</a>
                            </div>
                        </div>
                        <p>This is another comment.</p>
                        <p><strong>Rating:</strong> ★★★☆☆</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>