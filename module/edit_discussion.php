<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="css/edit_comment.css">
</head>

<body>
    <?php include 'index.php'; ?>

    <main>
        <h1>Edit Discussion</h1>

        <form method="POST" action="">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($discussion['title']); ?>" required>

            <label for="content">Content:</label>
            <textarea id="content" name="content" required>
                <?php echo htmlspecialchars($discussion['content']); ?>
            </textarea>

            <button type="submit">Save Changes</button>
        </form>
    </main>
</body>

</html>