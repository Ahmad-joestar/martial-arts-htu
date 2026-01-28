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

if (!isset($_SESSION['admin_initiated'])) {
    session_regenerate_id(true);
    $_SESSION['admin_initiated'] = true;
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 3) {
    header("Location: ../index.php"); 
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard</title>
    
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

    <section id="why-us" class="section">
      <h2 class="section-title">Welcome Admin. Choose what to manage</h2>
      <div class="container">
        <div class="reason">
          <h3>Instructors</h3>
          <a href="manage_instructors.php" class="btn reason-btn">Manage Instructors</a>
        </div>
        <div class="reason">
          <h3>Classes</h3>
          <a href="manage_classes.php" class="btn reason-btn">Manage Classes</a>
        </div>
        <div class="reason">
          <h3>Memberships</h3>
          <a href="manage_memberships.php" class="btn reason-btn">Manage Memberships</a>
        </div>
        <div class="reason">
          <h3>Courses</h3>
          <a href="manage_courses.php" class="btn reason-btn">Manage Courses</a>
        </div>
      </div>
    </section>

  
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script src="../javascript/javascript.js"></script>
</body>
</html>