<?php
include '../database.php';

$id = $_GET['update_id'];

// retrive and display user info from database
$sql = "SELECT * FROM `users` WHERE id = $id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);
$username = $row['username'];
$email = $row['email'];
$user_type = $row['user_type'];

if (isset($_POST['back'])) {
    header("Location: admin_user_list.php");
    exit();
}

if (isset($_POST['update'])) {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $user_type = $_POST["user_type"];

    if (!empty($password) && !empty($confirm_password)) {
        if ($password !== $confirm_password) {
            echo "Passwords do not match!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE `users` SET id = $id, username = '$username', email = '$email', password = '$hashed_password', user_type = '$user_type', updated_at = NOW() WHERE id = $id";
        }
    } else {
        $sql = "UPDATE `users` SET id = $id, username = '$username', email = '$email', user_type = '$user_type', updated_at = NOW() WHERE id = $id";
    }

    $result = mysqli_query($con, $sql);

    if ($result) {
        header("Location: admin_user_list.php");
        exit();
    } else {
        $error_message = "Error: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body>
    <?php include 'header.php' ?>
    <div class="container my-5">
        <h1>Update User Profile</h1>
        <form method="POST">
            <div class="form-group row my-3">
                <label class="col-sm-2 col-form-label">Username</label>
                <div class="col-sm-10">
                    <input type="text" name="username" class="form-control" value=<?php echo $username ?>>
                </div>
            </div>
            <div class="form-group row my-3">
                <label class="col-sm-2 col-form-label">Email Address</label>
                <div class="col-sm-10">
                    <input type="email" name="email" class="form-control" value=<?php echo $email ?>>
                </div>
            </div>
            <div class="form-group row my-3">
                <label class="col-sm-2 col-form-label">New Password</label>
                <div class="col-sm-10">
                    <input type="password" name="password" class="form-control" placeholder="********">
                </div>
            </div>
            <div class="form-group row my-3">
                <label class="col-sm-2 col-form-label">Confirm New Password</label>
                <div class="col-sm-10">
                    <input type="password" name="confirm_password" class="form-control" placeholder="********">
                </div>
            </div>
            <fieldset class="form-group my-3">
                <div class="row">
                    <legend class="col-form-label col-sm-2 pt-0">User Role</legend>
                    <div class="col-sm-10">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="user_type" value="user" <?php if ($user_type == 'user') echo 'checked'; ?>>
                            <label class="form-check-label">
                                User
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="user_type" value="admin" <?php if ($user_type == 'admin') echo 'checked'; ?>>
                            <label class="form-check-label">
                                Admin
                            </label>
                        </div>
                    </div>
                </div>
            </fieldset>
            <div class="form-group row">
                <div class="col-sm-10">
                    <button type="submit" name="back" class="btn btn-outline-primary">Back</button>
                    <button type="submit" name="update" class="btn btn-success">Update</button>
                </div>
            </div>
        </form>
    </div>
</body>

</html>