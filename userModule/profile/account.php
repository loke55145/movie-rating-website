<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page | Group 13</title>
    <link rel="stylesheet" href="../css/profile.css">
</head>

<body>
    <div class="container">
        <div class="sidebar">
            <h2>My Profile</h2>
            <ul>
                <li><a href="../profile/account.php">My Account</a></li>
                <li><a href="../profile/watchlist.php">My Watchlist</a></li>
                <li><a href="../profile/ratings.php">My Ratings</a></li>
                <li><a href="#">Sign Out</a></li>
            </ul>
        </div>

        <div class="content">
            <div id="account" class="account-section">
                <h3>My Account</h3>
                <form id="account-form">
                    <label for="avatar">Avatar:</label>
                    <input type="file" id="avatar" name="avatar">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email">
                    <label for="phone">Phone Number:</label>
                    <input type="tel" id="phone" name="phone">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password">
                    <button type="submit">Save Changes</button>
                    <button type="button" id="delete-account">Delete Account</button>
                </form>
            </div>           
        </div>
    </div>
    
    <div id="confirmation-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <p>Are you sure you want to delete your account?</p>
            <button id="confirm-delete">Yes, Delete</button>
            <button id="cancel-delete">Cancel</button>
        </div>
    </div>
</body>

</html>