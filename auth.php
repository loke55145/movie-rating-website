<?php
// session_start();
// if (!isset($_SESSION["username"])) {
//     header("Location: login.php");
//     exit();
// }

session_start();
$userID = $_SESSION['userID'];
if (!isset($_SESSION["userID"])) {
    header("Location: login.php");
    exit();
}
?>