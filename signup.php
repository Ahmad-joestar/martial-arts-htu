<?php
session_start();
include 'connect.php';

session_regenerate_id(true);

if (isset($_POST['adduser'])) {
    $first_name = mysqli_real_escape_string($con, $_POST['first_name']);
    $last_name  = mysqli_real_escape_string($con, $_POST['last_name']);
    $email      = mysqli_real_escape_string($con, $_POST['email']);
    $gender     = mysqli_real_escape_string($con, $_POST['gender']);
    $username   = mysqli_real_escape_string($con, $_POST['username']);
    $pass       = $_POST['password'];
    
    if (strlen($pass) < 8) {
        echo "<script>alert('Password must be at least 8 characters');</script>";
        exit();
    }
    
    $sql = "SELECT username FROM users WHERE username = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) == 0) {
        mysqli_stmt_close($stmt);
        
        $sql2 = "INSERT INTO users (first_name, last_name, email, gender, username, password) 
                 VALUES (?, ?, ?, ?, ?, ?)";
        $stmt2 = mysqli_prepare($con, $sql2);
        mysqli_stmt_bind_param($stmt2, "ssssss", $first_name, $last_name, $email, $gender, $username, $pass);
        
        if (mysqli_stmt_execute($stmt2)) {
            $new_user_id = mysqli_insert_id($con);
            $_SESSION["username"] = $username;
            $_SESSION['user_id'] = $new_user_id;
            $_SESSION['last_activity'] = time();
            
            session_regenerate_id(true);
            
            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Could not process registration');</script>";
        }
        mysqli_stmt_close($stmt2);
    } else {
        echo "<script>alert('Username taken');</script>";
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="signbody">
    <div class="sign">
        <fieldset>
        <h1 class="signheader">Hello, and welcome to <span class="highlight">Martial Arts HTU</span>. Please fill out the following</h1>
            <form action="" method="post">
                <label for="first_name">Enter First name:</label><br>
                <input type="text" name="first_name" id="first_name" placeholder="Enter First name" required><br>
                <label for="last_name">Enter Last Name</label><br>
                <input type="text" name="last_name" id="last_name" placeholder="Enter Last name" required><br>
                <label for="email">Enter your email</label><br>
                <input type="email" id="email" name="email" placeholder="Enter your email" required><br>
                <label for="gender">Select your gender</label><br>
                <select name="gender" id="gender" required>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select><br>
                <label for="username">Set your Username:</label><br>
                <input type="text" name="username" id="username" placeholder="Set your username" required ><br>
                <label for="password">Enter password:</label><br>
                <input type="password" name="password" id="password" placeholder="Set password" required minlength="8"><br><br>
                <input type="submit" value="Sign Up" class="button" name="adduser">
                </form>
                <a href="signin.php" class="signref">Already have an account? Log in</a>
        </fieldset>
    </div>
</body>
</html>