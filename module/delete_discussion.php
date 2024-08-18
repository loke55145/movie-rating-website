<?php
include '../database.php';

// Get the comment ID from the URL
$discussion_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$movie_id = $_GET['movie_id'];

// Ensure the comment ID is valid
if ($discussion_id <= 0) {
    echo '<p>Invalid comment ID.</p>';
    exit();
}

// Fetch the comment to get the associated movie ID
$sql = "SELECT * FROM discussions WHERE id = $discussion_id";
$result = mysqli_query($con, $sql);
$discussion = mysqli_fetch_row($result);

if ($result->num_rows != 1) {
    echo '<p>Discussion not found.</p>';
    exit();
}

// Delete the comment
$delete_sql = "DELETE FROM discussions WHERE id = $discussion_id";
if (mysqli_query($con, $delete_sql)) {
    header("Location:movie_detail.php?id=$movie_id");
    exit();
} else {
    echo "<p>Error updating comment</p>";
}
