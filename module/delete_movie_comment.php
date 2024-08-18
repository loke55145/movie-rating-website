<?php
include '../database.php';

// Get the comment ID from the URL
$comment_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ensure the comment ID is valid
if ($comment_id <= 0) {
    echo '<p>Invalid comment ID.</p>';
    exit();
}

// Fetch the comment to get the associated movie ID
$sql = "SELECT movie_id FROM comments WHERE id = $comment_id";
$result = mysqli_query($con, $sql);
$comment = mysqli_fetch_assoc($result);

if (!$comment) {
    echo '<p>Comment not found.</p>';
    exit();
}

$movie_id = $comment['movie_id'];

// Delete the comment
$delete_sql = "DELETE FROM comments WHERE id = $comment_id";

if (mysqli_query($con, $delete_sql)) {
    // Recalculate the average rating for the movie
    $result = mysqli_query($con, "SELECT AVG(rating) AS new_avg_comment_rating 
    FROM comments WHERE movie_id = $movie_id");
    $row = mysqli_fetch_assoc($result);
    $new_avg_comment_rating = round($row['new_avg_comment_rating']) !== null ? round($row['new_avg_comment_rating']) : 0;

    // Fetch the movie's existing rating
    $movie_result = mysqli_query($con, "SELECT rating FROM movies WHERE id = $movie_id");
    $movie_data = mysqli_fetch_assoc($movie_result);
    $existing_rating = $movie_data['rating'];

    // Update the movie's average rating
    $combined_rating = ($new_avg_comment_rating + $existing_rating) / 2;
    mysqli_query($con, "UPDATE movies SET rating = $combined_rating WHERE id = $movie_id");
    // Redirect back to the movie detail page
    header("Location: movie_detail.php?id=" . $comment['movie_id']);
    exit;
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($con);
}
