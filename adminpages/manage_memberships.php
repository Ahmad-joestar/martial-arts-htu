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

if (isset($_POST['Add'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $price = (float)$_POST['price'];
    $details = mysqli_real_escape_string($con, $_POST['details']);

    $sql = "SELECT * FROM memberships WHERE name = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $name);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 0) {
        mysqli_stmt_close($stmt);
        
        $sql2 = "INSERT INTO memberships (name, price, details) VALUES (?, ?, ?)";
        $stmt2 = mysqli_prepare($con, $sql2);
        mysqli_stmt_bind_param($stmt2, "sds", $name, $price, $details);
        
        if (mysqli_stmt_execute($stmt2)) {
            $_SESSION['success_message'] = 'Membership added successfully';
            header("Location: manage_memberships.php");
            exit();
        } else {
            $_SESSION['error_message'] = 'Error inserting membership: ' . mysqli_error($con);
        }
        mysqli_stmt_close($stmt2);
    } else {
        $_SESSION['error_message'] = 'Membership already exists';
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Membership Management</title>
    
    <link
      href="httpscdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
  
    <link rel="stylesheet" href="../css/style.css" />
    <style>
        .sign {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: blue;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
        }
        
        .alert {
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body class="body home">
    <header>
      <nav>
        <ul>
          <li><a href="../index.php"><i class="fa-solid fa-house"></i><span>Home</span></a></li>
          <li><a href="../aboutus.php"><i class="fa-solid fa-dumbbell"></i><span>Gym Info</span></a></li>
          <li><a href="../dashboard.php"><i class="fa-solid fa-user"></i><span>Dashboard</span></a></li>
          <li><a href="../joinus.php"><i class="fa-solid fa-money-bill-1"></i><span>Join Us</span></a></li>

          <?php if (isset($_SESSION["username"])) { ?>
            <li>
              <a href="../logout.php" onclick="return confirm('Are you sure?')">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Sign Out</span>
              </a>
            </li>
          <?php } else { ?>
            <li>
              <a href="../signin.php">
                <i class="fa-solid fa-right-to-bracket"></i>
                <span>Login</span>
              </a>
            </li>
          <?php } ?>
          
          <li>
            <a href="admin.php">
              <i class="fa-brands fa-black-tie"></i>
              <span>Admin</span>
            </a>
          </li>
        </ul>
      </nav>
    </header>

    <br><br><br>
    <div class="gym-image">
      <img src="../images/gym.png" alt="Gym Banner">
    </div>

    <?php
    if (isset($_SESSION['success_message'])) {
        echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
        unset($_SESSION['success_message']);
    }
    if (isset($_SESSION['error_message'])) {
        echo '<div class="alert alert-error">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
        unset($_SESSION['error_message']);
    }
    ?>

<section id="memberships" class="section">
    <h2 class="section-title">Memberships</h2>
    <div class="container">
        <?php
        $sql = "SELECT * FROM memberships ORDER BY id";
        $result = mysqli_query($con, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            $details = explode(' - ', $row['details']);
            echo '<div class="c-card">';
            echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
            echo '<h6><b>$' . htmlspecialchars($row['price']) . '</b></h6>';
            echo '<ul>';
            foreach ($details as $detail) {
                echo '<li>' . htmlspecialchars($detail) . '</li>';
            }
            echo '</ul>';
            
            echo '<form action="update_membership.php" method="GET">';
            echo '<input type="hidden" name="membership_id" value="' . htmlspecialchars($row['id']) . '">';
            echo '<button type="submit">UPDATE MEMBERSHIP</button>';
            echo '</form>';
            echo '<form action="delete_membership.php" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this membership?\');">';
            echo '<input type="hidden" name="membership_id" value="' . htmlspecialchars($row['id']) . '">';
            echo '<button type="submit">DELETE MEMBERSHIP</button>';
            echo '</form>';
            
            echo '</div>';
        }
        ?>
    </div>
</section>
<br><br>

<div class="sign">
    <fieldset>
        <form method="POST">
            <h2>Add a membership</h2>
            <label>Membership name</label><br>
            <input type="text" name="name" required><br><br>
            <label>Price ($)</label><br>
            <input type="number" name="price" step="0.01" min="0" required><br><br>
            <label>Details: (Please separate each detail with -)</label><br>
            <input type="text" name="details" required><br>
            <button type="submit" class="button" name="Add">Insert</button>
        </form>
    </fieldset>
</div>

<script src="../javascript/javascript.js"></script>
</body>
</html>