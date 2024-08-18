<?php
include '../database.php'; 

$status = "";
if (isset($_POST['new']) && $_POST['new'] == 1) {
    $title = $_REQUEST['title'];
    $synopsis = $_REQUEST['synopsis'];
    $poster_img = $_REQUEST['poster_img'];
    $release_date = $_REQUEST['release_date']; // Ensure this is in the correct format
    $director = $_REQUEST['director'];
    $genre = $_REQUEST['genre'];
    $cast = $_REQUEST['cast'];
    $runtime = $_REQUEST['runtime'];
    $language = $_REQUEST['language'];
    $country = $_REQUEST['country'];

    $target_dir = "movie_img/"; // Ensure this directory exists
    $poster_img = $target_dir . basename($_FILES["poster_img"]["name"]);

    if (move_uploaded_file($_FILES["poster_img"]["tmp_name"], $poster_img)) {
        $ins_query = "INSERT INTO movies (title, synopsis, poster_img, release_date, director, cast, genre, runtime, language, country) 
                      VALUES ('$title', '$synopsis', '$poster_img', '$release_date', '$director', '$cast', '$genre', '$runtime', '$language', '$country')";
        
        if (mysqli_query($con, $ins_query)) {
            $last_id = mysqli_insert_id($con); // Get the ID of the inserted movie
            header("Location: movie_detail.php?id=$last_id"); // Redirect with the ID
            exit();
        } else {
            die("Error: " . mysqli_error($con));
        }
    } else {
        echo "Failed to upload image.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="css/add_movie.css">
</head>

<body>
    <?php include 'index.php'; ?>

    <main>
        <h1>Add a New Movie</h1>
        <form class="add-movie-form" method="post" enctype="multipart/form-data">
            <input type="hidden" name="new" value="1" />
            <div class="form-group">
                <label for="title">Movie Title:</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="poster">Movie Poster:</label>
                <input type="file" id="poster_img" name="poster_img" accept="image/*" required>
            </div>
            <div class="form-group">
                <label for="director">Director:</label>
                <input type="text" id="director" name="director" required>
            </div>
            <div class="form-group">
                <label for="actors">Actors:</label>
                <input type="text" id="cast" name="cast" required>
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
                <input type="date" id="release_date" name="release_date" required>
            </div>
            <div class="form-group">
                <label for="runtime">Length (minutes):</label>
                <input type="number" id="runtime" name="runtime" required>
            </div>
            <div class="form-group">
                <label for="synopsis">Synopsis:</label>
                <textarea id="synopsis" name="synopsis" rows="4" required></textarea>
            </div>
            <button type="submit">Add Movie</button>
        </form>
    </main>
</body>

</html>