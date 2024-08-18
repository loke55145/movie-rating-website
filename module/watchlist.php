<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="css/profile.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <div class="sidebar">
            <h2>My Profile</h2>
            <ul>
                <li><a href="account.php">My Account</a></li>
                <li><a href="watchlist.php">My Watchlist</a></li>
                <li><a href="ratings.php">My Ratings</a></li>
                <li><a href="../sign_out.php">Sign Out</a></li>
            </ul>
        </div>
        <div class="rw-container">
            <div class="rw-section">
                <h2>My Watchlist</h2>
                <div class="rw-empty-section">
                    <div class="plus-icon">+</div>
                    <p>Your Watchlist is Empty</p>
                    <p>Add movies to your Watchlist to keep track of what you want to watch.</p>
                    <div class="rw-buttons">
                        <button>Browse Popular Movies</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>