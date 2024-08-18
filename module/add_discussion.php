<!DOCTYPE html>
<html lang="en">
<?php
include '../auth.php';
require '../database.php';

$movie_id = $_GET['id'];
$user_id = $_SESSION['userID'];

if (isset($_POST['new']) && $_POST['new'] == 1) {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $content = mysqli_real_escape_string($con, $_POST['content']);

    $discussion_query = "INSERT into discussions (title, user_id, movie_id, content, created_at, updated_at)
    values ('$title','$user_id','$movie_id','$content', NOW(), null)";
    if (mysqli_query($con, $discussion_query)) {
        $discussion_id = mysqli_insert_id($con);
        header("Location:discussion.php?id=$discussion_id");
        exit();
    } else {
        echo "<p>Error add discussion</p>";
    }
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/add_discussion.css">
    <title>Movie Rating Website</title>
</head>

<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h1>Create a Discussion</h1>
        <form name="form" method="post" action="">
            <label for="title">Title</label>
            <input type="hidden" name="new" value="1" />
            <input type="text" name="title" required>
            <label for="content">Content</label>
            <textarea name="content" required></textarea>
            <button type="submit">Submit</button>
        </form>
    </div>

</body>

</html>