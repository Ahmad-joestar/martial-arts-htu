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
    $sql = "UPDATE users SET membership_id = ? WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $membership_id, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
                alert('Membership updated successfully!');
                window.location.href='dashboard.php';
              </script>";
    } else {
        echo "<script>
                alert('Error: " . mysqli_error($con) . "');
                window.location.href='dashboard.php';
              </script>";
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Memberships</title>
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
  <body class="body home">
    <header>
      <nav>
        <ul>
          <li><a href="index.php"><i class="fa-solid fa-house"></i><span>Home</span></a></li>
          <li><a href="aboutus.php"><i class="fa-solid fa-dumbbell"></i><span>Gym Information</span></a></li>
          <li><a href="dashboard.php"><i class="fa-solid fa-user"></i><span>Dashboard</span></a></li>
          <li><a href="joinus.php"><i class="fa-solid fa-money-bill-1"></i><span>Join Us</span></a></li>
          <?php if (isset($_SESSION["username"])) { ?>
      <li>
          <a href="logout.php" onclick="return confirm('Are you sure?')">
          <i class="fa-solid fa-right-from-bracket"></i>
          <span>Sign Out</span>
        </a>
      </li>
  <?php } 
  else { ?>
      <li>
        <a href="signin.php">
          <i class="fa-solid fa-right-to-bracket"></i>
          <span>Login</span>
        </a>
      </li>
  <?php 
} ?>
<?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == 3) { ?>
  <li>
     <a href="adminpages/admin.php">
    <i class="fa-brands fa-black-tie"></i>
    <span>Admin</span>
    </a>
    </li>
    <?php 
} ?>
        </ul>
      </nav>
    </header>
    <div class="gym-image">
  <img src="images/gym.png" alt="Gym Banner" >
</div>
<br><br>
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
        if (isset($_SESSION['username'])) {
            echo '<form action="change_membership.php" method="POST">';
            echo '<input type="hidden" name="membership_id" value="' . $row['id'] . '">';
            echo '<button type="submit">Change Membership</button>';
            echo '</form>';
        } elseif (!isset($_SESSION['username'])) {
            echo '<button type="button">Login to change membership</button>';
        }
        echo '</div>';
    }
    ?>
      </div>
    </section>
</body>
</html>