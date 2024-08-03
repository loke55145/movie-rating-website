<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="add_discussion.css">
    <title>Movie Rating Website</title>
</head>

<body>

    <div class="container">
        <h1>Create a Discussion</h1>
        <form action="/submit-discussion" method="POST">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" required>

            <label for="author">Author</label>
            <input type="text" id="author" name="author" required>

            <label for="movie">Movie</label>
            <select id="movie" name="movie" required>
                <option value="" disabled selected>Select a movie</option>
                <option value="movie1">Movie 1</option>
                <option value="movie2">Movie 2</option>
                <option value="movie3">Movie 3</option>
                <!-- Add more movies as options here -->
            </select>

            <label for="content">Content</label>
            <textarea id="content" name="content" required></textarea>

            <button type="submit">Submit</button>
        </form>
    </div>

</body>

</html>