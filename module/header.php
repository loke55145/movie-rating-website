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
        <div class="account">
            <?php
            $select = mysqli_query($con, "SELECT * FROM `users` WHERE id = '$userID'") or die('query failed');
            $is_result = mysqli_num_rows($select);

            if ($is_result > 0) {
                $fetch = mysqli_fetch_assoc($select);
                $profile_picture = $fetch['profile_picture'];
                $username = $fetch['username'];
                $account_link = 'account.php';
            } else {
                // Set default values if the user is not logged in or the query fails
                $profile_picture = 'default-picture.png';
                $username = 'Guest';
                $account_link = 'login.php';
            }

            echo '<img src="uploads/' . ($profile_picture ?: 'default-picture.png') . '">';
            ?>

            <span class="username"><?php echo $username; ?></span>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="movie.php">Movie</a></li>
            <?php
            if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
                echo '<li><a href="add_movie.php">Add Movie</a></li>';
                echo '<li><a href="admin_user_list.php">User List</a></li>';
            }
            ?>
        </ul>
    </nav>

    <script>
        // Redirect account link to appropriate page
        document.querySelector('.account').onclick = function() {
            window.location.href = '<?php echo $account_link; ?>';
        };
    </script>
</body>

</html>