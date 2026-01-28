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

if (isset($_POST['membership_id']) && isset($_SESSION['username'])) {
    $membership_id = (int)$_POST['membership_id'];
    $user_id = (int)$_SESSION['user_id'];
    
    $sql = "SELECT membership_id FROM users WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    
    if ($row['membership_id']) {
        echo "<script>alert('You already have a membership assigned'); window.location.href='dashboard.php';</script>";
        exit();
    }
    
    $sql2 = "UPDATE users SET membership_id = ? WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql2);
    mysqli_stmt_bind_param($stmt, "ii", $membership_id, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Membership added successfully!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($con) . "'); window.location.href='dashboard.php';</script>";
    }
    mysqli_stmt_close($stmt);
}
?>