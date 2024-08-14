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
        if (isset($_POST["login"])) {
            $email = $_POST["email"];
            $password = $_POST["password"];
            require_once "../database.php";
            $sql = "SELECT * FROM users WHERE email = '$email'";
            $result = mysqli_query($con, $sql);
            $user = mysqli_fetch_array($result, MYSQLI_ASSOC);
            if ($user) {
                if (password_verify($password, $user["password"])) {
                    session_start();
                    $_SESSION["userID"] = $user["id"];
                    header("Location: index.php");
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
                <input type="email" name="email" placeholder="Email">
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