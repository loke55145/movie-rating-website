<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/add_discussion.css">
    <title>Movie Rating Website</title>
</head>

<body>
    <?php include 'index.php'; ?>
    <div class="container">
        <h1>Create a Discussion</h1>
        <form action="/submit-discussion" method="POST">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" required>

            <input type="text" id="author" name="author" required hidden>

            <input type="text" id="movie" name="movie" required hidden>

            <label for="content">Content</label>
            <textarea id="content" name="content" required></textarea>

            <button type="submit">Submit</button>
        </form>
    </div>

</body>

</html>