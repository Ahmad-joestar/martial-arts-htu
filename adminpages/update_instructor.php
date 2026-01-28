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

$coach_id = (int)$_GET['coach_id'];

if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $role = mysqli_real_escape_string($con, $_POST['role']);
    $qualifications = mysqli_real_escape_string($con, $_POST['qualifications']);

    $sql = "UPDATE coaches SET name = ?, role = ?, qualifications = ? WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "sssi", $name, $role, $qualifications, $coach_id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success_message'] = 'Instructor updated successfully';
        header("Location: manage_instructors.php");
        exit();
    } else {
        $_SESSION['error_message'] = 'Error updating instructor: ' . mysqli_error($con);
    }
    mysqli_stmt_close($stmt);
}

// Get coach data with prepared statement
$sql = "SELECT * FROM coaches WHERE id = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $coach_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$coach = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$coach) {
    die("Instructor not found");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Instructor</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
    <link rel="stylesheet" href="../css/style.css" />
</head>
<body class="signbody">
    <div class="sign">
        <fieldset>
            <form method="POST">
               <h2>Update Instructor</h2>
                <label>Instructor name</label><br>
                <input type="text" name="name" value="<?php echo htmlspecialchars($coach['name']); ?>" required><br><br>
                <label>Role</label><br>
                <input type="text" name="role" value="<?php echo htmlspecialchars($coach['role']); ?>" required><br><br>
                <label>Qualifications</label><br>
                <input type="text" name="qualifications" value="<?php echo htmlspecialchars($coach['qualifications']); ?>" required><br>
    
                <button type="submit" class="button" name="update">Save Changes</button>
                <a href="manage_instructors.php">Cancel</a>
            </form>
        </fieldset>
    </div>
</body>
</html>