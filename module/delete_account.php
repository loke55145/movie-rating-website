<?php
include 'header.php';
include '../database.php';

$userID = $_SESSION['userID'];

// Handle confirmation and deletion
if (isset($_POST['confirm_delete'])) {
    // Delete user account directly from the database
    $deleteQuery = mysqli_query($con, "DELETE FROM `users` WHERE id = '$userID'");
    if ($deleteQuery) {
        // Destroy the session and redirect to the homepage or login page
        session_destroy();
        header('Location: login.php');
        exit();
    } else {
        die('Deletion failed: ' . mysqli_error($con));
    }
}

// Handle cancel deletion
if (isset($_POST['cancel_delete'])) {
    header('Location: account.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Deletion</title>
    <link rel="stylesheet" href="css/profile.css">
</head>

<body>
    <div class="confirmation">
        <h2>Are you sure you want to delete your account?</h2>
        <form action="" method="POST">
            <button type="submit" name="confirm_delete">Yes, delete my account</button>
            <button type="submit" name="cancel_delete">No, take me back</button>
        </form>
    </div>
</body>

</html>