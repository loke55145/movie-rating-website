<?php
include '../database.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="css/profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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

        <div class="content">
            <div id="account" class="account-section">
                <h3>My Account</h3>

                <?php
                $userID = $_SESSION['userID'];
                $select = mysqli_query($con, "SELECT * FROM `users` WHERE id = '$userID'") or die('query failed');
                if (mysqli_num_rows($select) > 0) {
                    $fetch = mysqli_fetch_assoc($select);
                }
                ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    <!-- display user profile picture -->
                    <div class="upload">
                        <?php
                        if ($fetch['profile_picture'] == '') {
                            echo '<img src="images/default-picture.png">';
                        } else {
                            echo '<img src="uploads/' . $fetch['profile_picture'] . '">';
                        }
                        ?>
                    </div>

                </form>

                <form action="" method="POST" enctype="multipart/form-data">
                    <!-- display current user information -->

                    <label for="username">Username:</label>
                    <input type="text" name="username" value="<?php echo $fetch['username']; ?>">

                    <label for="email">Email:</label>
                    <input type="email" name="email" value="<?php echo $fetch['email']; ?>">
                </form>

                <div class="form-actions">
                    <a href="update_profile.php" class="edit-profile">Edit Profile</a>
                    <a href="delete_account.php" class="delete-account">Delete Account</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>