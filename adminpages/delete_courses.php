<?php
session_start();
include '../connect.php';

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 3600)) {
    session_unset();
    session_destroy();
    header("Location: ../signin.php");
    exit();
}
$_SESSION['last_activity'] = time();

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 3) {
    header("Location: ../index.php");
    exit();
}

if (isset($_POST['course_id'])) {
    $course_id = (int)$_POST['course_id'];
    

    $sql1 = "UPDATE users SET course_id = NULL WHERE course_id = ?";
    $stmt1 = mysqli_prepare($con, $sql1);
    mysqli_stmt_bind_param($stmt1, "i", $course_id);
    mysqli_stmt_execute($stmt1);
    mysqli_stmt_close($stmt1);
    
    $sql2 = "DELETE FROM courses WHERE id = ?";
    $stmt2 = mysqli_prepare($con, $sql2);
    mysqli_stmt_bind_param($stmt2, "i", $course_id);
    
    if (mysqli_stmt_execute($stmt2)) {
        $_SESSION['success_message'] = 'Course deleted successfully.';
        header("Location: manage_courses.php");
        exit();
    } else {
        $_SESSION['error_message'] = 'Error deleting course: ' . mysqli_error($con);
        header("Location: manage_courses.php");
        exit();
    }
    mysqli_stmt_close($stmt2);
} else {
    die("Invalid request");
}
?>