<?php
session_start();
include 'connect.php';

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 3600)) {
    session_unset();
    session_destroy();
    header("Location: signin.php");
    exit();
}
$_SESSION['last_activity'] = time();

if (!isset($_SESSION['username'])) {
    header("Location: signin.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

if (isset($_POST['user_id']) && (int)$_POST['user_id'] == $user_id) {
    $sql1 = "DELETE FROM user_courses WHERE user_id = ?";
    $stmt1 = mysqli_prepare($con, $sql1);
    mysqli_stmt_bind_param($stmt1, "i", $user_id);
    mysqli_stmt_execute($stmt1);
    mysqli_stmt_close($stmt1);
    
    $sql2 = "DELETE FROM users WHERE id = ?";
    $stmt2 = mysqli_prepare($con, $sql2);
    mysqli_stmt_bind_param($stmt2, "i", $user_id);
    
    if (mysqli_stmt_execute($stmt2)) {
        session_unset();
        session_destroy();
        header("Location: signin.php");
        exit();
    } else {
        echo "Error deleting user";
    }
    mysqli_stmt_close($stmt2);
} else {
    die("Unauthorized");
}
?>