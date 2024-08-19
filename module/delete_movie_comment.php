<?php
include '../database.php';
session_start();

// Get user ID from session
$userID = intval($_SESSION['userID']);

// Get the comment ID from the URL
$comment_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch the comment to get the associated movie ID and user ID
$sql = "SELECT movie_id, user_id FROM comments WHERE id = $comment_id";
$result = mysqli_query($con, $sql);
$comment = mysqli_fetch_assoc($result);

// Ensure the comment exists
if (!$comment) {
    echo '<p>Comment not found.</p>';
    exit;
}

// Check if the comment belongs to the logged-in user
if ($comment['user_id'] != $userID) {
    die('You are not allowed to delete this comment!');
}

// Delete the comment
$delete_sql = "DELETE FROM comments WHERE id = $comment_id";
if (mysqli_query($con, $delete_sql)) {
    $movie_id = $comment['movie_id'];

    // Fetch the fixed rating from the fixed_rating table
    $fixed_rating_query = "SELECT fixed_rating FROM fixed_rating WHERE movie_id = $movie_id";
    $fixed_rating_result = mysqli_query($con, $fixed_rating_query);
    $fixed_rating_row = mysqli_fetch_assoc($fixed_rating_result);

    if ($fixed_rating_row) {
        $fixed_rating = $fixed_rating_row['fixed_rating'];
    } else {
        echo "Error: Fixed rating not found for this movie.";
        exit;
    }

    // Check if there are any comments left for the movie
    $result = mysqli_query($con, "SELECT COUNT(*) as comment_count FROM comments WHERE movie_id = $movie_id");
    $row = mysqli_fetch_assoc($result);
    $comment_count = $row['comment_count'];

    if ($comment_count > 0) {
        // Recalculate the average rating from comments
        $result = mysqli_query($con, "SELECT AVG(rating) as new_avg_comment_rating FROM comments WHERE movie_id = $movie_id");
        $row = mysqli_fetch_assoc($result);
        $new_avg_comment_rating = round($row['new_avg_comment_rating'], 2);

        // Calculate the combined rating
        $combined_rating = ($fixed_rating + $new_avg_comment_rating) / 2;
    } else {
        // No comments left, use only the fixed rating
        $combined_rating = $fixed_rating;
    }

    // Update the movie's average rating
    $update_sql = "UPDATE movies SET rating = $combined_rating WHERE id = $movie_id";
    if (mysqli_query($con, $update_sql)) {
        // Redirect back with ID
        header("Location: movie_detail.php?id=" . $movie_id);
        exit;
    } else {
        echo "Error updating movie rating: " . mysqli_error($con);
    }
} else {
    echo "Error deleting comment: " . mysqli_error($con);
}
?>