<!--
default admin account:
username/email:     admin123 or admin123@gmail.com
password:           admin123
-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewpoint" content="width=device-width,initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="css/login_regis.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>

<body>
    <div class="wrapper">
        <?php
        session_start();
        if (isset($_POST["login"])) {
            $usernameOrEmail = $_POST["usernameOrEmail"];
            $password = $_POST["password"];

            require_once "../database.php";

            // Check if the input is an email address or a username
            if (filter_var($usernameOrEmail, FILTER_VALIDATE_EMAIL)) {
                // Input is an email
                $sql = "SELECT * FROM users WHERE email = '$usernameOrEmail'";
            } else {
                // Input is a username
                $sql = "SELECT * FROM users WHERE username = '$usernameOrEmail'";
            }

            $result = mysqli_query($con, $sql);
            $user = mysqli_fetch_array($result, MYSQLI_ASSOC);

            if ($user) {
                if (password_verify($password, $user["password"])) {
                    //session_start();
                    $_SESSION["userID"] = $user["id"];
                    $_SESSION["userType"] = $user["user_type"];

                    // Check the user type
                    if ($user["user_type"] == "admin") {
                        $_SESSION["is_admin"] = true;
                        //header("Location: admin_user_list.php");
                        header("Location: index.php");
                    } else {
                        $_SESSION["is_admin"] = false;
                        header("Location: index.php");
                    }

                    die();
                } else {
                    echo "<div class='alert alert-danger'>Username and/or Password is incorrrect. Please try again</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Username and/or Password is incorrrect. Please try again</div>";
            }
        }
        ?>

        <form action="" method="post" enctype="multipart/form-data">
            <h1>Login</h1>
            <div class="input-box">
                <input type="text" name="usernameOrEmail" placeholder="Username or Email">
                <i class='bx bxs-user'></i>
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Password">
                <i class='bx bxs-lock-alt'></i>
            </div>

            <button type="submit" name="login" class="btn">Login</button>

            <div class="register-link">
                <p>Don't have an account? <a href="register.php">Register now</a></p>
            </div>
        </form>
    </div>
</body>

</html>