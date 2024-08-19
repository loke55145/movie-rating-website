<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="css/movie_detail.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.css">
</head>

<body>

    <?php
    include('header.php');
    include('../database.php');
    include("../auth.php");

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

    // To get the userID
    $userID = $fetch['id'];
    // echo "userID: $userID";

    if ($userID == 0) {
        echo 'User is not logged in.';
        exit;
    }

    /* Movie Module */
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

    /* Rating Module */
    // Calculate the total number of ratings
    $rating_sql = "SELECT COUNT(*) AS total_ratings,
    SUM(rating = 1) AS rating_1,
    SUM(rating = 2) AS rating_2,
    SUM(rating = 3) AS rating_3,
    SUM(rating = 4) AS rating_4,
    SUM(rating = 5) AS rating_5
    FROM comments WHERE movie_id = $movie_id";

    $rating_result = mysqli_query($con, $rating_sql);
    $rating_data = mysqli_fetch_assoc($rating_result);
    $total_ratings = $rating_data['total_ratings'];

    // Handle form submission and update comments and ratings
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
        if ($userID) {
            // Fetch the username from the database 
            $username_query = "SELECT username FROM users WHERE id = $userID";
            $result = mysqli_query($con, $username_query);

            if ($result) {
                $row = mysqli_fetch_assoc($result);
                $username = $row['username'];  // Fetch username

                $movie_id = (int)$_POST['movie_id'];  // Get the movie_id from the form
                $comment = mysqli_real_escape_string($con, $_POST['comment']);
                $rating = (int)$_POST['rating'];

                // Insert the new comment
                $sql = "INSERT INTO comments (user_id, movie_id, comment, rating) VALUES ($userID, $movie_id, '$comment', $rating)";

                if (mysqli_query($con, $sql)) {
                    $fixed_rating_result = mysqli_query($con, "SELECT fixed_rating FROM fixed_rating WHERE movie_id = $movie_id");
                    $fixed_rating_row = mysqli_fetch_assoc($fixed_rating_result);

                    // Check if a fixed rating already exists for this movie
                    if (!$fixed_rating_row) {
                        $result = mysqli_query($con, "SELECT rating FROM movies WHERE id = $movie_id");
                        $row = mysqli_fetch_assoc($result);
                        $fixed_rating = $row['rating'];

                        // Insert the fixed rating into the fixed_rating table
                        $insert_fixed_rating_sql = "INSERT INTO fixed_rating (movie_id, fixed_rating) VALUES ($movie_id, $fixed_rating)";
                        mysqli_query($con, $insert_fixed_rating_sql);
                    } else {
                        // Use the existing fixed rating
                        $fixed_rating = $fixed_rating_row['fixed_rating'];
                    }

                    // Fetch the new average rating from the comments
                    $result = mysqli_query($con, "SELECT AVG(rating) as new_avg_comment_rating FROM comments WHERE movie_id = $movie_id");
                    $row = mysqli_fetch_assoc($result);
                    $new_avg_comment_rating = $row['new_avg_comment_rating'];

                    $combined_rating = round((($fixed_rating + $new_avg_comment_rating) / 2), 2);

                    // Update the movie's average rating
                    $update_sql = "UPDATE movies SET rating = $combined_rating WHERE id = $movie_id";

                    if (mysqli_query($con, $update_sql)) {
                        // Redirect back with ID
                        header("Location: movie_detail.php?id=$movie_id"); 
                    } else {
                        echo "Error updating rating: " . mysqli_error($con);
                    }
                } else {
                    echo "Error inserting comment: " . mysqli_error($con);
                }
            } else {
                echo "Error fetching username: " . mysqli_error($con);
            }
        }
    }

    // Retrieve updated comments
    $result = mysqli_query($con, "SELECT comments.*, users.username FROM comments 
    INNER JOIN users ON comments.user_id = users.id 
    WHERE comments.movie_id = $movie_id 
    ORDER BY comments.created_at DESC");

    // Calculate percentage for each rating
    $rating_breakdown = [
        1 => $total_ratings ? round(($rating_data['rating_1'] / $total_ratings) * 100, 2) : 0,
        2 => $total_ratings ? round(($rating_data['rating_2'] / $total_ratings) * 100, 2) : 0,
        3 => $total_ratings ? round(($rating_data['rating_3'] / $total_ratings) * 100, 2) : 0,
        4 => $total_ratings ? round(($rating_data['rating_4'] / $total_ratings) * 100, 2) : 0,
        5 => $total_ratings ? round(($rating_data['rating_5'] / $total_ratings) * 100, 2) : 0
    ];

    // Feedback and Discussion Module
    $discussion_query =  "SELECT * FROM discussions";
    $discussion_result = mysqli_query($con, $discussion_query);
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
                <!--                 if (strpos($movie['poster_img'], '/t/p/') === 0) {
                    // TMDb Image
                    echo "<img src='https://image.tmdb.org/t/p/w200/" . htmlspecialchars($movie['poster_img']) . "' alt='Movie Poster'>";
                } else {
                    // Local Upload (relative to the current directory)
                    echo "<img src='movie_img/" . htmlspecialchars(basename($movie['poster_img'])) . "' alt='Movie Poster'>";
                }
                ?> -->
                <!--                 <img src="https://image.tmdb.org/t/p/w200/<?php echo htmlspecialchars($movie['poster_img']); ?>" alt="Movie Poster"> -->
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

                <!--                 <p><strong>Director: </strong><?php echo htmlspecialchars($movie['director']); ?></p>
                <p><strong>Cast: </strong><?php echo htmlspecialchars($movie['cast']); ?></p>
                <p><strong>Genre: </strong><?php echo htmlspecialchars($movie['genre']); ?></p>
                <p><strong>Country/Region: </strong><?php echo htmlspecialchars($movie['country']); ?></p>
                <p><strong>Language: </strong><?php echo htmlspecialchars($movie['language']); ?></p>
                <p><strong>Release Date: </strong><?php echo htmlspecialchars($movie['release_date']); ?></p>
                <p><strong>Length: </strong><?php echo htmlspecialchars($movie['runtime']); ?> minutes</p> -->

            </div>

            <!-- average rating and progress bar  -->
            <div class="movie-rating">
                <h2>Average Rating</h2>
                <p><?php echo htmlspecialchars($movie['rating']); ?> out of 5</p>

                <!--                 <p><?php echo htmlspecialchars($movie['rating']) / 2; ?> out of 5</p> -->

                <div class="rating-breakdown">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <div class="rating-bar">
                            <span class="rating-label">
                                <?php echo $i; ?> <i class="fa fa-star"></i>
                            </span>
                            <div class="progress-bar-container">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo $rating_breakdown[$i]; ?>%;"></div>
                                </div>
                            </div>
                            <span class="rating-percentage">(<?php echo $rating_data["rating_$i"]; ?>)</span>
                        </div>
                    <?php endfor; ?>
                </div>
                <p>Total Reviews: <?php echo $total_ratings; ?></p>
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
                <button class="add-discussion-button" onclick="window.location.href='add_discussion.php?id=<?php echo $movie_id; ?>';">
                    Add Discussion
                </button>

            </div>
            <?php
            if (mysqli_num_rows($discussion_result) > 0) {
                // If discussions exist, display them
                echo '<div class="discussion-list">';
                while ($discussion_row = mysqli_fetch_assoc($discussion_result)) {
                    echo '<div class="discussion-item" onclick="window.location.href=\'discussion.php?id=' . $discussion_row['id'] . '&movie_id=' . $movie_id . '\';">';
                    echo '<h3>' . htmlspecialchars($discussion_row['title']) . '</h3>';
                    echo '<p>' . htmlspecialchars($discussion_row['content']) . '</p>';
                    echo '</div>';
                }
                echo '</div>';
            } else {
                // If no discussions exist, display a message
                echo '<div class="no-discussion-message">';
                echo '<p>No discussions available. Please click the button above to add a new discussion.</p>';
                echo '</div>';
            }
            ?>
        </div>

        <!-- ratings and comments  -->
        <div class="movie-detail">
            <div class="comments-section">
                <h2>Comments & Ratings</h2>
                <div class="comment-form">
                    <form method="POST" action="">
                        <!-- Hidden input to pass the movie_id -->
                        <input type="hidden" name="movie_id" value="<?php echo $movie_id; ?>">
                        <div class="rating-input">
                            <div class="star-icon">
                                <input type="radio" name="rating" id="rating-5" value="5">
                                <label for="rating-5" class="fa fa-star"></label>
                                <input type="radio" name="rating" id="rating-4" value="4">
                                <label for="rating-4" class="fa fa-star"></label>
                                <input type="radio" name="rating" id="rating-3" value="3">
                                <label for="rating-3" class="fa fa-star"></label>
                                <input type="radio" name="rating" id="rating-2" value="2">
                                <label for="rating-2" class="fa fa-star"></label>
                                <input type="radio" name="rating" id="rating-1" value="1"required>
                                <label for="rating-1" class="fa fa-star"></label>
                            </div>
                            <textarea name="comment" placeholder="Write a comment..." required></textarea>
                            <button type="submit" name="submit" value="Submit">Submit</button>
                        </div>
                    </form>
                </div>

                <div class="comments-list">
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <div class="single-comment">
                            <div class="comment-header">
                                <div class="user-info">
                                    <?php echo htmlspecialchars($row['username']); ?> |
                                    <?php
                                    // Display created_at if edited_at is not set, otherwise display edited_at
                                    if ($row['edited_at']) {
                                        echo date('Y-m-d H:i:s', strtotime($row['edited_at'])) . ' <span style="color: grey;">(edited)</span>';
                                    } else {
                                        echo date('Y-m-d H:i:s', strtotime($row['created_at']));
                                    }
                                    ?>
                                </div>
                                <div class="comment-actions">
                                    <a href="edit_movie_comment.php?id=<?php echo $row['id']; ?>">edit</a> |
                                    <a href="delete_movie_comment.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this comment?')">delete</a>
                                </div>
                            </div>
                            <p><?php echo htmlspecialchars($row['comment']); ?></p>
                            <p><strong>Rating:</strong>
                                <?php
                                for ($i = 1; $i <= 5; $i++) {
                                    echo $i <= $row['rating'] ? '<span style="color: #fd4;">★</span>' : '☆';
                                }
                                ?>
                            </p>
                        </div>
                    <?php endwhile; ?>
                </div>

            </div>
        </div>
    </main>
</body>

</html>