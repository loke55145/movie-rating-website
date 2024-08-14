<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="css/profile.css">
</head>

<body>
    <?php include 'index.php'; ?>
    <div class="container">
        <div class="sidebar">
            <h2>My Profile</h2>
            <ul>
                <li><a href="account.php">My Account</a></li>
                <li><a href="watchlist.php">My Watchlist</a></li>
                <li><a href="profile/ratings.php">My Ratings</a></li>
                <li><a href="sign_out.php">Sign Out</a></li>
            </ul>
        </div>
        <div class="rw-container">
            <div class="rw-section">
                <h2>My Ratings</h2>
                <div class="rw-empty-section">
                    <div class="icon">&#9733;</div>
                    <p>No Movie Ratings Yet</p>
                    <p>Rate each Movie you watched by using a 5 star scale to share your thoughts and reaction.</p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>