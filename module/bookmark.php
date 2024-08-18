<?php
// Include database connection and session handling
include '../database.php';
include '../auth.php';

$user_id = $_SESSION['userID'];
$movie_id = intval($_POST['movie_id']);

$check_query = "SELECT * FROM watchlist WHERE user_id=$user_id AND movie_id=$movie_id";
$check_result = mysqli_query($con, $check_query);
if ($check_result->num_rows == 1) {
    echo "<script>
        alert('Movie is already in your watchlist.');
        window.location.href = 'movie_detail.php?id=" . $movie_id . "';
    </script>";
} else {
    $query = "INSERT INTO watchlist (user_id, movie_id, added_at) 
VALUES ($user_id, $movie_id, NOW())";
    if (mysqli_query($con, $query)) {
        echo "<script>
    alert('Movie added to watchlist successfully.');
    window.location.href = 'movie_detail.php?id=" . $movie_id . "';
</script>";
    } else {
        echo "<script>
        alert('Error adding movie to watchlist: " . mysqli_error($con) . "');
        window.location.href = 'movie_detail.php?id=" . $movie_id . "';
    </script>";
    }
}
