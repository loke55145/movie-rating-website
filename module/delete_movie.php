<?php
    require('../database.php');
    $id=$_GET['id'];
    $query = "DELETE FROM movies WHERE id=$id";
    $result = mysqli_query($con,$query) or die ( mysqli_error($con));
    header("Location: movie.php");
    exit();
?>