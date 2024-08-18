<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="css/profile.css">
</head>

<body>
    <?php
    include 'header.php';
    include '../database.php';

    // Get the user ID from session
    // $userID = $_SESSION['userID']; 
    // $userID = isset($_SESSION['userID']);
    $userID = $fetch['id'];
    // Ensure user is logged in
    if (!isset($_SESSION['userID'])) {
        header('Location: login.php'); // Redirect to login if not logged in
        exit();
    }

    // Query to get comments and ratings made by the user
    $query = "
    SELECT c.comment, c.rating, m.title
    FROM comments c
    JOIN movies m ON c.movie_id = m.id
    WHERE c.user_id = $userID
    ORDER BY c.created_at DESC"; // Assuming you have a 'date' column for sorting

    $result = mysqli_query($con, $query);

    if (!$result) {
        die('Error: ' . mysqli_error($con));
    }

    $ratings = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $ratings[] = $row;
    }
    ?>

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

        <div class="content">
            <div class="rw-container">
                <div class="rw-section">
                    <h2>My Ratings</h2>
                    <?php if (empty($ratings)) { ?>
                        <div class="rw-empty-section">
                            <div class="icon">&#9733;</div>
                            <p>No Movie Ratings Yet</p>
                            <p>Rate each Movie you watched by using a 5 star scale to share your thoughts and reaction.</p>
                        </div>
                    <?php } else { ?>
                        <div class="rw-ratings-list">
                            <?php foreach ($ratings as $rating) { ?>
                                <div class="rw-rating-item">
                                    <h3><?php echo htmlspecialchars($rating['title']); ?></h3>
                                    <p>Rating: <?php echo htmlspecialchars($rating['rating']); ?> stars</p>
                                    <p>Comment: <?php echo htmlspecialchars($rating['comment']); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>