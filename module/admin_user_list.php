<?php
include '../database.php';
include('../auth.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Rating Website</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>

<body>
    <div class="container bg-light pt-5">
        <h1>User List</h1>
        <div class="d-flex mb-3">
            <div class="me-auto p-2"><a class="btn btn-outline-dark my-2" href="admin_add_user.php" role="button">Add User</a></div>
            <div class="p-2"><a class="btn btn-outline-dark my-2" href="admin_profile.php" role="button">Profile</a></div>
            <div class="p-2"><a class="btn btn-outline-dark my-2 float-right" href="../sign_out.php" role="button">Logout</a></div>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">User ID</th>
                    <th scope="col">Username</th>
                    <th scope="col">Email Address</th>
                    <th scope="col">User Type</th>
                    <th scope="col">Created At</th>
                    <th scope="col">Updated At</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $sql = "SELECT * FROM `users`";
                $result = mysqli_query($con, $sql);

                if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $id = $row['id'];
                        $username = $row['username'];
                        $email = $row['email'];
                        $user_type = $row['user_type'];
                        $created_at = $row['created_at'];
                        $updated_at = $row['updated_at'];

                        // Check the current username and disable the update and delete function
                        $is_disabled = ($userID == $id) ? 'disabled' : '';

                        echo ' <tr>
                        <th scope="row"> ' . $id . ' </th>
                        <td> ' . $username . ' </td>
                        <td> ' . $email . ' </td>
                        <td> ' . $user_type . ' </td>
                        <td> ' . $created_at . ' </td>
                        <td> ' . $updated_at . ' </td>
                        <td>
                        <a class="btn btn-outline-success m-1 ' . $is_disabled . ' " href="admin_update_user.php?update_id=' . $id . '">Update</a>
                        <a class="btn btn-outline-danger m-1 ' . $is_disabled . ' " href="admin_delete_user.php?delete_id=' . $id . '">Delete</a>
                        </td>
                        </tr>';
                    }
                }
                ?>

            </tbody>
        </table>

    </div>
</body>

</html>