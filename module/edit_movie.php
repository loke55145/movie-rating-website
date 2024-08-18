<?php
    require('../database.php');
    
    // Get movie ID and fetch movie details
    $movie_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $sql = "SELECT * FROM movies WHERE id = $movie_id";
    $result = mysqli_query($con, $sql);

    // Check if query was successful and returned a movie
    if ($result && mysqli_num_rows($result) > 0) {
        $movie = mysqli_fetch_assoc($result);
    } else {
        echo "Movie not found.";
        exit; // Stop further execution if movie is not found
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
<!-- <?php include 'header.php'; ?> -->

    <main>
        <p> <a href="add_movie.php">Add Movie</a></p>
        <h1>Edit Movie Details</h1>

        <?php
        if(isset($_POST['new']) && $_POST['new']==1)
        {
        $id=$_REQUEST['id'];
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

        $target_dir = "movie_img/"; 
        $poster_img = isset($_FILES['poster_img']['name']) ? $target_dir . basename($_FILES["poster_img"]["name"]) : '';

        if (!empty($poster_img) && move_uploaded_file($_FILES["poster_img"]["tmp_name"], $poster_img)) {
            $update = "UPDATE movies SET 
                title='" . $title . "',
                synopsis='" . $synopsis . "', 
                poster_img='" . $poster_img . "', 
                release_date='" . $release_date . "', 
                director='" . $director . "', 
                cast='" . $cast . "', 
                genre='" . $genre . "', 
                runtime='" . $runtime . "', 
                language='" . $language . "', 
                country='" . $country . "' 
                WHERE id='" . $id . "'";
        } else {
            // If no image was uploaded, do not update poster_img field
            $update = "UPDATE movies SET 
                title='" . $title . "',
                synopsis='" . $synopsis . "', 
                release_date='" . $release_date . "', 
                director='" . $director . "', 
                cast='" . $cast . "', 
                genre='" . $genre . "', 
                runtime='" . $runtime . "', 
                language='" . $language . "', 
                country='" . $country . "' 
                WHERE id='" . $id . "'";
        }

        mysqli_query($con, $update) or die(mysqli_error($con));
        header("Location: movie_detail.php?id=$id");
        
        }else {
        ?>

        <form method="POST" action="" enctype="multipart/form-data" class="add-movie-form">
            <input type="hidden" name="new" value="1">
            <input type="hidden" name="id" value="<?= $movie['id'] ?>">

            <div class="form-group">
                <label for="title">Movie Title:</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($movie['title']) ?>" required>
            </div>
            <div class="form-group">
                <label for="synopsis">Synopsis:</label>
                <textarea id="synopsis" name="synopsis" rows="4" required><?= htmlspecialchars($movie['synopsis']) ?></textarea>
            </div>
            <div class="form-group">
                <label for="poster">Movie Poster:</label>
                <input type="file" id="poster" name="poster_img">
                <p>Current Poster: <img src="<?= htmlspecialchars($movie['poster_img']) ?>" alt="Current Poster" style="width: 100px;"></p>
            </div>
            <div class="form-group">
                <label for="release_date">Release Date:</label>
                <input type="date" id="release_date" name="release_date" value="<?= htmlspecialchars($movie['release_date']) ?>" required>
            </div>
            <div class="form-group">
                <label for="director">Director:</label>
                <input type="text" id="director" name="director" value="<?= htmlspecialchars($movie['director']) ?>" required>
            </div>
            <div class="form-group">
                <label for="genre">Genre:</label>
                <input type="text" id="genre" name="genre" value="<?= htmlspecialchars($movie['genre']) ?>" required>
            </div>
            <div class="form-group">
                <label for="cast">Cast:</label>
                <input type="text" id="cast" name="cast" value="<?= htmlspecialchars($movie['cast']) ?>" required>
            </div>
            <div class="form-group">
                <label for="runtime">Length (minutes):</label>
                <input type="number" id="runtime" name="runtime" value="<?= htmlspecialchars($movie['runtime']) ?>" required>
            </div>
            <div class="form-group">
                <label for="language">Language:</label>
                <input type="text" id="language" name="language" value="<?= htmlspecialchars($movie['language']) ?>" required>
            </div>
            <div class="form-group">
                <label for="country">Country/Region:</label>
                <input type="text" id="country" name="country" value="<?= htmlspecialchars($movie['country']) ?>" required>
            </div>

            <button type="submit">Save Changes</button>
        </form>
        <?php } ?>
    </main>
</body>

</html>