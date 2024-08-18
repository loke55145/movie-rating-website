<?php
include '../database.php';

// Get the comment ID from the URL
$comment_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$discussion_id = $_GET['discussion_id'];

// Ensure the comment ID is valid
if ($comment_id <= 0) {
    echo '<p>Invalid comment ID.</p>';
    exit();
}

// Fetch the comment to get the associated movie ID
$sql = "SELECT * FROM discussion_comments WHERE id = $comment_id";
$result = mysqli_query($con, $sql);
$comment = mysqli_fetch_row($result);

if ($result->num_rows != 1) {
    echo '<p>Comment not found.</p>';
    exit();
}

// Delete the comment
$delete_sql = "DELETE FROM discussion_comments WHERE id = $comment_id";
if (mysqli_query($con, $delete_sql)) {
    header("Location:discussion.php?id=$discussion_id");
    exit();
} else {
    echo "<p>Error updating comment</p>";
}
