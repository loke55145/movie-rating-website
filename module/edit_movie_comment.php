<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Comments & Ratings</title>
    <link rel="stylesheet" href="css/movie_detail.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.css">
</head>

<body>
    <?php
    include '../database.php';
    include 'header.php';

    // Get the comment ID from the URL
    $comment_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $userID = $_SESSION['userID'];

    // Fetch the comment details from the database
    $sql = "SELECT * FROM comments WHERE id = $comment_id";
    $result = mysqli_query($con, $sql);
    $comment = mysqli_fetch_assoc($result);

    // Ensure the comment exists
    if (!$comment) {
        echo '<p>Comment not found.</p>';
        exit;
    }

    // Check if the comment belongs to the logged-in user
    if ($comment['user_id'] != $userID) {
        die('You are not allowed to edit this comment');
    }

    // Handle the form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
        $comment_id = (int)$_POST['comment_id'];
        $comment_text = mysqli_real_escape_string($con, $_POST['comment']);

        // Retrieve the current rating of the comment from the database
        $current_comment_result = mysqli_query($con, "SELECT rating 
        FROM comments 
        WHERE id = $comment_id");
        $current_comment_data = mysqli_fetch_assoc($current_comment_result);
        $current_rating = $current_comment_data['rating'];

        // Get the new rating from the form submission
        $new_rating = isset($_POST['rating']) ? (int)$_POST['rating'] : $current_rating;

        // Update the comment and rating in the database
        $update_sql = "UPDATE comments 
        SET comment = '$comment_text', rating = $new_rating, edited_at = CURRENT_TIMESTAMP 
        WHERE id = $comment_id";

        if (mysqli_query($con, $update_sql)) {
            // Only recalculate and update the average rating if the rating has changed
            if ($new_rating != $current_rating) {
                $movie_id = $comment['movie_id']; // get movie_id from the fetched comment
                $result = mysqli_query($con, "SELECT AVG(rating) as new_avg_comment_rating 
                FROM comments WHERE movie_id = $movie_id");
                $row = mysqli_fetch_assoc($result);
                $new_avg_comment_rating = round($row['new_avg_comment_rating'], 2);

                // Fetch the movie's existing rating
                $movie_result = mysqli_query($con, "SELECT rating FROM movies WHERE id = $movie_id");
                $movie_data = mysqli_fetch_assoc($movie_result);
                $existing_rating = $movie_data['rating'];

                // Update the movie's average rating
                $combined_rating = ($new_avg_comment_rating + $existing_rating) / 2;
                mysqli_query($con, "UPDATE movies SET rating = $combined_rating WHERE id = $movie_id");
            }

            echo "Comment updated successfully.";
            // Redirect back to the movie details page with a success message
            header("Location: movie_detail.php?id=" . $comment['movie_id']);
            exit;
        } else {
            echo "Error: " . $update_sql . "<br>" . mysqli_error($con);
        }
    }
    ?>

    <form method="POST" action="">
        <div class="movie-detail">
            <div class="comments-section">
                <h2>Edit Comments & Ratings</h2>
                <div class="comment-form">
                    <input type="hidden" name="comment_id" value="<?php echo htmlspecialchars($comment_id); ?>">
                    <div class="rating-input">
                        <div class="star-icon">
                            <input type="radio" name="rating" id="rating-5" value="5" <?php if ($comment['rating'] == 5) echo 'checked'; ?>>
                            <label for="rating-5" class="fa fa-star"></label>
                            <input type="radio" name="rating" id="rating-4" value="4" <?php if ($comment['rating'] == 4) echo 'checked'; ?>>
                            <label for="rating-4" class="fa fa-star"></label>
                            <input type="radio" name="rating" id="rating-3" value="3" <?php if ($comment['rating'] == 3) echo 'checked'; ?>>
                            <label for="rating-3" class="fa fa-star"></label>
                            <input type="radio" name="rating" id="rating-2" value="2" <?php if ($comment['rating'] == 2) echo 'checked'; ?>>
                            <label for="rating-2" class="fa fa-star"></label>
                            <input type="radio" name="rating" id="rating-1" value="1" <?php if ($comment['rating'] == 1) echo 'checked'; ?>>
                            <label for="rating-1" class="fa fa-star"></label>
                        </div>
                    </div>

                    <textarea name="comment" required><?php echo htmlspecialchars($comment['comment']); ?></textarea>
                    <button type="submit" name="update">Save Changes</button>
                </div>
            </div>
        </div>
    </form>

</body>

</html>