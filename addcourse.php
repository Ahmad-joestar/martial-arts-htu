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

if (isset($_POST['course_id']) && isset($_SESSION['username'])) {
    $course_id = (int)$_POST['course_id'];
    $user_id = (int)$_SESSION['user_id'];
    
    $check = "SELECT * FROM user_courses WHERE user_id = ? AND course_id = ?";
    $stmt = mysqli_prepare($con, $check);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $course_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('You are already enrolled in this course'); window.location.href='dashboard.php';</script>";
        mysqli_stmt_close($stmt);
        exit();
    }
    mysqli_stmt_close($stmt);
    
    $sql = "INSERT INTO user_courses (user_id, course_id) VALUES (?, ?)";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $course_id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Course added successfully!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($con) . "'); window.location.href='dashboard.php';</script>";
    }
    mysqli_stmt_close($stmt);
}
?>