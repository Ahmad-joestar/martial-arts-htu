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

$membership_id = (int)$_GET['membership_id'];

if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $price = (float)$_POST['price'];
    $details = mysqli_real_escape_string($con, $_POST['details']);

    $sql = "UPDATE memberships SET name = ?, price = ?, details = ? WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "sdsi", $name, $price, $details, $membership_id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success_message'] = 'Membership updated successfully';
        header("Location: manage_memberships.php");
        exit();
    } else {
        $_SESSION['error_message'] = 'Error updating membership: ' . mysqli_error($con);
    }
    mysqli_stmt_close($stmt);
}

// Get membership data with prepared statement
$sql = "SELECT * FROM memberships WHERE id = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $membership_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$membership = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$membership) {
    die("Membership not found");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Membership</title>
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
               <h2>Update Membership</h2>
                <label>Membership name</label><br>
                <input type="text" name="name" value="<?php echo htmlspecialchars($membership['name']); ?>" required><br><br>
                <label>Price ($)</label><br>
                <input type="number" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($membership['price']); ?>" required><br><br>
                <label>Details: (Please separate each detail with -)</label><br>
                <input type="text" name="details" value="<?php echo htmlspecialchars($membership['details']); ?>" required><br>
    
                <button type="submit" class="button" name="update">Save Changes</button>
                <a href="manage_memberships.php" style="display:inline-block; margin-left:10px;">Cancel</a>
            </form>
        </fieldset>
    </div>
</body>
</html>