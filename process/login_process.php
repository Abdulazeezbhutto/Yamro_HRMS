<?php
session_start();
require_once("../require/database_connection.php");

if (isset($_REQUEST['submit']) && $_REQUEST['submit'] === "login") {

    $user_name = mysqli_real_escape_string($connection, $_REQUEST["username"]);
    $user_password = mysqli_real_escape_string($connection, $_REQUEST["password"]);

    // Query to check user and get role
    $query = "
        SELECT users.*, roles.role_name 
        FROM users 
        INNER JOIN roles ON users.role_id = roles.role_id
        WHERE users.email = '$user_name' AND users.password = '$user_password'
    ";
    
    $result = mysqli_query($connection, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Store user data in session
        $_SESSION['user'] = $user;

        // Redirect based on role_id
        if ($user['role_id'] == 1) {
            header("Location: ../admin/admin_dashboard.php");
            exit();
        } elseif ($user['role_id'] == 2) {
            header("Location: ../employee/employee_dashboard.php");
            exit();
        } else {
            echo "<script>alert('Role not recognized'); window.location.href='login.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid username or password'); window.location.href='login.php';</script>";
    }
}
?>
