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
        <h1>Edit Movie Comment</h1>

        <form method="POST" action="">
            <label for="rating">Rating:</label>
            <select id="rating" name="rating" required>
                <option value="5">5 Stars</option>
                <option value="4">4 Stars</option>
                <option value="3">3 Stars</option>
                <option value="2">2 Stars</option>
                <option value="1">1 Star</option>
            </select>

            <label for="comment">Comment:</label>
            <textarea id="comment" name="comment" required>
                <?php echo htmlspecialchars($comment['text']); ?>
            </textarea>

            <button type="submit">Save Changes</button>
        </form>
    </main>
</body>

</html>