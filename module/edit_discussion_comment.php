<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="css/edit_comment.css">
</head>

<body>
    <?php
    include 'header.php';
    include '../auth.php';
    require '../database.php';

    $user_id = $_SESSION['userID'];
    $comment_id = $_GET['id'];

    $comment_query = "SELECT * FROM discussion_comments WHERE id=$comment_id";
    $result = mysqli_query($con, $comment_query);
    $comment = mysqli_fetch_assoc($result);

    if (isset($_POST['new']) && $_POST['new'] == 1) {
        $content = $_POST['comment'];
        $comment_sql = "UPDATE discussion_comments 
        SET comment = '$content', edited_at = NOW() 
        WHERE id = $comment_id";
        if (mysqli_query($con, $comment_sql)) {
            $discussion_id = $comment['discussion_id'];
            header("Location:discussion.php?id=$discussion_id");
            exit();
        } else {
            echo "<p>Error updating comment</p>";
        }
    }
    ?>

    <main>
        <h1>Edit Discussion Comment</h1>
        <form method="POST" action="">
            <input type="hidden" name="new" value="1" />
            <label for="comment">Comment:</label>
            <textarea id="comment" name="comment" required>
                <?php echo htmlspecialchars($comment['comment']); ?>
            </textarea>
            <button type="submit">Save Changes</button>
        </form>
    </main>
</body>

</html>