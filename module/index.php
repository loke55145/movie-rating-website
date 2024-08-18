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
            <img src="profile-picture.jpg" alt="Profile Picture" class="profile-pic">
            <span class="username">Username</span>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="movie.php">Movie</a></li>
            <li><a href="add_movie.php">Add Movie</a></li>
        </ul>
    </nav>
</body>

</html>