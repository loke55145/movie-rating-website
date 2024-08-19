<?php
include('../database.php');
include('../auth.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css">
</head>

<body>
    <header>
        <div class="logo" onclick="window.location.href='movie.php';">MyMovieSite</div>
        <div class="search-bar">
            <form action="search_movie.php" method="GET" style="display: flex; align-items: center; gap: 5px;">
                <input type="text" name="query" placeholder="Search for movies...">
                <button type="submit">Search</button>
            </form>
        </div>
        <div onclick="window.location.href='account.php';" class="account">
            <?php
            $select = mysqli_query($con, "SELECT * FROM `users` WHERE id = '$userID'") or die('query failed');
            if (mysqli_num_rows($select) > 0) {
                $fetch = mysqli_fetch_assoc($select);
            }


            if ($fetch['profile_picture'] == '') {
                echo '<img src="images/default-picture.png">';
            } else {
                echo '<img src="uploads/' . $fetch['profile_picture'] . '">';
            }

            ?>

            <span class="username"><?php echo $fetch['username']; ?></span>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="movie.php">Movie</a></li>
            <?php
            if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
                echo '<li><a href="add_movie.php">Add Movie</a></li>';
            }
            ?>
        </ul>
    </nav>
</body>

</html>