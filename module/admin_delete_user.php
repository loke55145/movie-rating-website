<?php
include '../database.php';

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];

    $sql = "DELETE FROM `users` WHERE id = $id";
    $result = mysqli_query($con, $sql);

    if ($result) {
        header('Location: admin_user_list.php');
        exit();
    } else {
        $error_message = "Error: " . mysqli_error($con);
    }
}
?>