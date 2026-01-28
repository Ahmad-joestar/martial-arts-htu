<?php
session_start();
include 'connect.php';

session_regenerate_id(true);

if(isset($_POST['signin'])){
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        
        if ($password === $row['password']) {
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_id'] = $row['id'];
            
            $_SESSION['last_activity'] = time();
            
            session_regenerate_id(true);
            
            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Invalid username or password');</script>";
        }
    } else {
        echo "<script>alert('Invalid username or password');</script>";
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="signbody">
    <div class="sign">
        <fieldset>
            <h1 class="signheader">Hello, and welcome to <span class="highlight">Martial Arts HTU</span>. Please fill out the following</h1>
            <form method="post">
                <label for="username">Enter your Username:</label>
                <br>
                <input type="text" name="username" id="username" placeholder="Enter your username" required ><br>
                <label for="password">Enter password:</label><br>
                <input type="password" name="password" id="password" placeholder="Enter password" required minlength="8"><br><br>
                <input type="submit" name="signin" value="Sign In" class="button">
            </form>
            <a href="signup.php" class="signinref">Don't have an account here? Sign up</a>
        </fieldset>
    </div>
</body>
</html>