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

if (isset($_POST['coach_id'])) {
    $coach_id = (int)$_POST['coach_id'];
    
    $sql = "DELETE FROM coaches WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $coach_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success_message'] = 'Coach deleted successfully.';
        header("Location: manage_instructors.php");
        exit();
    } else {
        $_SESSION['error_message'] = 'Error deleting coach: ' . mysqli_error($con);
        header("Location: manage_instructors.php");
        exit();
    }
    mysqli_stmt_close($stmt);
} else {
    die("Invalid request");
}
?>