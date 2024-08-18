<?php
session_start();
session_destroy();
header("Location: module/login.php");

// session_start();
// if (session_destroy()) {

//     header("Location: login.php");
//     exit();
// }
?>