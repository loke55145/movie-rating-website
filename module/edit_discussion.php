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
    $discussion_id = $_GET['id'];

    $discussion_query = "SELECT * FROM discussions WHERE id=$discussion_id";
    $result = mysqli_query($con, $discussion_query);
    $discussion = mysqli_fetch_assoc($result);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $title = mysqli_real_escape_string($con, $_POST['title']);
        $content = mysqli_real_escape_string($con, $_POST['content']);

        $discussion_sql = "UPDATE discussions 
        SET title = '$title', content = '$content', updated_at = NOW() 
        WHERE id = $discussion_id";
        if (mysqli_query($con, $discussion_sql)) {
            header("Location:discussion.php?id=$discussion_id");
            exit();
        } else {
            echo "<p>Error updating discussion</p>";
        }
    }
    ?>

    <main>
        <h1>Edit Discussion</h1>
        <form method="POST" action="">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title"
                value="<?php echo htmlspecialchars($discussion['title']); ?>" required>
            <label for="content">Content:</label>
            <textarea id="content" name="content" required>
                <?php echo htmlspecialchars($discussion['content']); ?>
            </textarea>
            <button type="submit">Save Changes</button>
        </form>
    </main>
</body>

</html>