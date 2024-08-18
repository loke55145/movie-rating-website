<?php
include 'header.php';
include '../database.php';

if (isset($_POST['update_profile'])) {

    $update_username = mysqli_real_escape_string($con, $_POST['update_username']);
    $update_email = mysqli_real_escape_string($con, $_POST['update_email']);

    $message = [];

    // Check if the new username already exists for another user
    $check_username = mysqli_query($con, "SELECT username FROM `users` WHERE username = '$update_username' AND id != '$userID'") or die('query failed');
    if (mysqli_num_rows($check_username) > 0) {
        $message[] = 'Username already taken, please choose another one!';
    } else {
        // Proceed with the update if the username is not taken
        mysqli_query($con, "UPDATE `users` SET username = '$update_username', email = '$update_email', updated_at = NOW() WHERE id = '$userID'") or die('query failed');
    }

    // Handle password update
    $old_password = $_POST['old_password'];
    $update_password = mysqli_real_escape_string($con, $_POST['update_password']);
    $new_password = mysqli_real_escape_string($con, $_POST['new_password']);
    $confirm_new_password = mysqli_real_escape_string($con, $_POST['confirm_new_password']);


    if (!empty($update_password) && empty($new_password) && empty($confirm_new_password)) {
        $message[] = 'Please enter the new password and confirm it!';
    } elseif (!empty($update_password) && !empty($new_password) && empty($confirm_new_password)) {
        $message[] = 'Please confirm your new password!';
    } elseif (!empty($update_password) && !empty($new_password) && !empty($confirm_new_password)) {
        if (!password_verify($update_password, $old_password)) {
            $message[] = 'Old password not matched!';
        } elseif ($new_password != $confirm_new_password) {
            $message[] = 'New password and confirm password do not match!';
        } else {
            $hashed_new_password = password_hash($confirm_new_password, PASSWORD_DEFAULT);
            mysqli_query($con, "UPDATE `users` SET password = '$hashed_new_password', updated_at = NOW() WHERE id = '$userID'") or die('Query failed');
            $message[] = 'Password updated successfully!';
        }
    }

    // Handle profile picture update
    $update_profile_pic = $_FILES['update_profile_pic']['name'];
    $update_profile_pic_size = $_FILES['update_profile_pic']['size'];
    $update_profile_pic_tmp_name = $_FILES['update_profile_pic']['tmp_name'];
    $update_profile_pic_folder = 'uploads/' . $update_profile_pic;

    if (!empty($update_profile_pic)) {
        if ($update_profile_pic_size > 2000000) {
            $message[] = 'Your new image size is too big!';
        } else {
            $profile_pic_update_query = mysqli_query($con, "UPDATE `users` SET profile_picture = '$update_profile_pic', updated_at = NOW() WHERE id = '$userID'") or die('query failed');
            if ($profile_pic_update_query) {
                move_uploaded_file($update_profile_pic_tmp_name, $update_profile_pic_folder);
            }
            $message[] = 'Your new image updated succssfully!';
        }
    }

    if (empty($message)) {
        $message[] = 'Profile updated successfully!';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMovie Rating Website</title>
    <link rel="stylesheet" href="css/update_profile.css">
</head>

<body>
    <div class="update-profile">

        <?php
        $select = mysqli_query($con, "SELECT * FROM `users` WHERE id = '$userID'") or die('query failed');
        if (mysqli_num_rows($select) > 0) {
            $fetch = mysqli_fetch_assoc($select);
        }
        ?>

        <form action="" method="post" enctype="multipart/form-data">
            <h1>Edit Profile</h1>
            <?php
            if ($fetch['profile_picture'] == '') {
                echo '<img src="images/default-picture.png">';
            } else {
                echo '<img src="uploads/' . $fetch['profile_picture'] . '">';
            }

            if (isset($message)) {
                foreach ($message as $msg) {
                    echo '<div class="message">' . $msg . '</div>';
                }
            }
            ?>
            <div class="flex">
                <div class="inputBox">
                    <span>Username :</span>
                    <input type="text" name="update_username" value="<?php echo $fetch['username']; ?>" class="box">
                    <span>Your email :</span>
                    <input type="email" name="update_email" value="<?php echo $fetch['email']; ?>" class="box">
                    <span>Update your picture :</span>
                    <input type="file" name="update_profile_pic" accept="image/jpg, image/jpeg, image/png" class="box">
                </div>
                <div class="inputBox">
                    <input type="hidden" name="old_password" value="<?php echo $fetch['password']; ?>">
                    <span>Old password :</span>
                    <input type="password" name="update_password" placeholder="Old Password" class="box">
                    <span>New password :</span>
                    <input type="password" name="new_password" placeholder="New Password" class="box">
                    <span>Confirm password :</span>
                    <input type="password" name="confirm_new_password" placeholder="Confirm New Password" class="box">
                </div>
            </div>
            <input type="submit" value="update profile" name="update_profile" class="btn">
            <a href="account.php" class="delete-btn">Back</a>
        </form>

    </div>

</body>

</html>