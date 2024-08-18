<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/discussion.css">
    <title>Movie Rating Website</title>
</head>

<body>
    <?php
    include 'header.php';
    require '../database.php';
    include("../auth.php");

    $user_id = $_SESSION['userID'];
    $discussion_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $movie_id = $_GET['movie_id'];

    // Fetch discussion details
    $query = "SELECT discussions.*, users.username, movies.title AS movie_title 
              FROM discussions
              JOIN users ON discussions.user_id = users.id
              JOIN movies ON discussions.movie_id = movies.id
              WHERE discussions.id = $discussion_id";
    $result = mysqli_query($con, $query);

    if ($result) {
        $discussion = mysqli_fetch_assoc($result);
    } else {
        echo "<p>Error fetching discussion: " . mysqli_error($con) . "</p>";
        exit();
    }

    $is_author = ($discussion['user_id'] == $user_id);

    // Fetch comments
    $comment_query = "SELECT discussion_comments.*, users.username 
                      FROM discussion_comments
                      JOIN users ON discussion_comments.user_id = users.id
                      WHERE discussion_comments.discussion_id = $discussion_id
                      ORDER BY discussion_comments.created_at DESC";
    $comment_result = mysqli_query($con, $comment_query);

    if (isset($_POST['new']) && $_POST['new'] == 1) {
        $content = mysqli_real_escape_string($con, $_POST['content']);
        $comment_sql = "INSERT INTO discussion_comments (discussion_id, user_id, comment, created_at, edited_at)
                        VALUES ('$discussion_id', '$user_id', '$content', NOW(), NULL)";
        if (mysqli_query($con, $comment_sql)) {
            header("Location:discussion.php?id=$discussion_id");
            exit();
        } else {
            echo "<p>Error adding comment: " . mysqli_error($con) . "</p>";
        }
    }
    ?>

    <div class="content">
        <h1><?php echo htmlspecialchars($discussion['title']); ?></h1>
        <div class="details">
            <?php echo htmlspecialchars($discussion['username']); ?> |
            <?php echo htmlspecialchars($discussion['created_at']); ?> |
            <?php echo htmlspecialchars($discussion['movie_title']); ?>
        </div>
        <div class="post-content">
            <?php echo htmlspecialchars($discussion['content']); ?>
        </div>
        <div class="actions">
            <?php if ($is_author) : ?>
                <div class="discussion-actions">
                    <a href="edit_discussion.php?id=<?php echo $discussion_id; ?>" class="btn">Edit Discussion</a>
                    <a href="delete_discussion.php?id=<?php echo $discussion_id; ?>&movie_id=<?php echo $discussion['movie_id']; ?>"
                        onclick="return confirm('Are you sure you want to delete this discussion?')">Delete</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="comments-section">
        <h2>Comments</h2>
        <form class="comment" action="" method="post">
            <input type="hidden" name="new" value="1" />
            <textarea name="content" placeholder="Write a comment..." required></textarea>
            <button>Submit</button>
        </form>
        <div class="comments-list">
            <?php
            if (mysqli_num_rows($comment_result) > 0) {
                while ($comment = mysqli_fetch_assoc($comment_result)) {
                    echo '<div class="single-comment">';
                    echo '<div class="comment-header">';
                    echo '<div class="user-info">';
                    echo htmlspecialchars($comment['username']) . ' | ' . htmlspecialchars($comment['created_at']);
                    echo '</div>';
                    echo '<div class="comment-actions">
                            <a href="edit_discussion_comment.php?id=' . $comment['id'] . '">edit</a> | 
                            <a href="delete_discussion_comment.php?id=' . $comment['id'] . '&discussion_id=' . $comment['discussion_id'] .
                        '" onclick="return confirm(\'Are you sure you want to delete this comment?\')">delete</a>
                        </div>';
                    echo '</div>';
                    echo '<p>' . htmlspecialchars($comment['comment']) . '</p>';
                    echo '</div>';
                }
            } else {
                echo '<div class="no-comments-message">';
                echo '<p>No comments available.</p>';
                echo '</div>';
            }
            ?>
        </div>
    </div>

</body>

</html>