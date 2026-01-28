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

if (isset($_POST['update'])) {
    $first_name  = mysqli_real_escape_string($con, $_POST['first_name']);
    $last_name   = mysqli_real_escape_string($con, $_POST['last_name']);
    $email       = mysqli_real_escape_string($con, $_POST['email']);
    $gender      = mysqli_real_escape_string($con, $_POST['gender']);
    $username    = mysqli_real_escape_string($con, $_POST['username']);
    $pass        = $_POST['password'];
    
    if (strlen($pass) < 8) {
        echo "<script>alert('Password must be at least 8 characters');</script>";
        exit();
    }
    
    $sql = "SELECT username FROM users WHERE username = ? AND id != ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "si", $username, $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) == 0) {
        mysqli_stmt_close($stmt);
        
        $sql2 = "UPDATE users 
                SET first_name = ?, last_name = ?, email = ?, 
                    gender = ?, username = ?, password = ?
                WHERE id = ?";
        $stmt2 = mysqli_prepare($con, $sql2);
        mysqli_stmt_bind_param($stmt2, "ssssssi", $first_name, $last_name, $email, $gender, $username, $pass, $user_id);
        
        if (mysqli_stmt_execute($stmt2)) {
            $_SESSION['username'] = $username;
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Error updating data";
        }
        mysqli_stmt_close($stmt2);
    } else {
        echo "<script>alert('Username taken');</script>";
        mysqli_stmt_close($stmt);
    }
}

$sql = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Profile</title>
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
    <link rel="stylesheet" href="css/style.css" />
</head>
<body class="signbody">
    <div class="sign">
        <fieldset>
            <form method="POST">
               <h2>Update Your Information</h2>
                <label>First Name</label><br>
                <input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required><br><br>
                <label>Last Name</label><br>
                <input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required><br><br>
                <label>Email</label><br>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required><br><br>
                <label>Gender</label><br>
                <select name="gender" required>
                    <option value="male" <?php if($user['gender']=="male") echo "selected"; ?>>Male</option>
                    <option value="female" <?php if($user['gender']=="female") echo "selected"; ?>>Female</option>
                </select><br><br>
                <label for="username">Username:</label><br>
                <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($user['username']); ?>" required><br>
                <label for="password">Password:</label><br>
                <input type="password" name="password" id="password"value="<?php echo htmlspecialchars($user['password']);?>" required minlength="8"><br><br>
                <button type="submit" class="button" name="update">Save Changes</button>
                <a href="dashboard.php" style="display:inline-block; margin-left:10px;">Cancel</a>
            </form>
        </fieldset>
    </div>
</body>
</html>