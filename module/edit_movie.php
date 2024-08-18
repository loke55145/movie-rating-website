<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="css/add_movie.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <h1>Edit Movie Details</h1>

        <form method="POST" action="" class="add-movie-form">
            <div class="form-group">
                <label for="title">Movie Title:</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="year">Release Year:</label>
                <input type="number" id="year" name="year" required>
            </div>
            <div class="form-group">
                <label for="poster">Movie Poster:</label>
                <input type="file" id="poster" name="poster" required>
            </div>
            <div class="form-group">
                <label for="director">Director:</label>
                <input type="text" id="director" name="director" required>
            </div>
            <div class="form-group">
                <label for="actors">Actors:</label>
                <input type="text" id="actors" name="actors" required>
            </div>
            <div class="form-group">
                <label for="genre">Genre:</label>
                <input type="text" id="genre" name="genre" required>
            </div>
            <div class="form-group">
                <label for="country">Country/Region:</label>
                <input type="text" id="country" name="country" required>
            </div>
            <div class="form-group">
                <label for="language">Language:</label>
                <input type="text" id="language" name="language" required>
            </div>
            <div class="form-group">
                <label for="release-date">Release Date:</label>
                <input type="date" id="release-date" name="release-date" required>
            </div>
            <div class="form-group">
                <label for="length">Length (minutes):</label>
                <input type="number" id="length" name="length" required>
            </div>
            <div class="form-group">
                <label for="synopsis">Synopsis:</label>
                <textarea id="synopsis" name="synopsis" rows="4" required></textarea>
            </div>
            <button type="submit">Save Change</button>
        </form>
    </main>
</body>

</html>