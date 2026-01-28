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

// Select user information
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Select membership information
$membership = null;
$sql2 = "
    SELECT m.* 
    FROM memberships m
    JOIN users u ON u.membership_id = m.id
    WHERE u.id = ?
";
$stmt2 = mysqli_prepare($con, $sql2);
mysqli_stmt_bind_param($stmt2, "i", $user_id);
mysqli_stmt_execute($stmt2);
$result2 = mysqli_stmt_get_result($stmt2);
$membership = mysqli_fetch_assoc($result2);
mysqli_stmt_close($stmt2);

// Select upcoming courses
$sql3 = "
    SELECT c.* 
    FROM courses c
    JOIN user_courses uc ON uc.course_id = c.id
    WHERE uc.user_id = ?
";
$stmt3 = mysqli_prepare($con, $sql3);
mysqli_stmt_bind_param($stmt3, "i", $user_id);
mysqli_stmt_execute($stmt3);
$result_courses = mysqli_stmt_get_result($stmt3);
mysqli_stmt_close($stmt3);

// Store the result for later use
$courses_data = [];
while ($course = mysqli_fetch_assoc($result_courses)) {
    $courses_data[] = $course;
}
// Reset pointer for the result set (we'll use $courses_data array instead)
mysqli_data_seek($result_courses, 0); // Reset pointer if needed, but we're using array now

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow"> 
<title>User Dashboard | Martial Arts HTU</title>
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
<body>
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
<section class="user-info">
    <h2 class="section-title">Your Information</h2>
    <table class="info-table">
        <tr><th>Username</th><td><?php echo htmlspecialchars($user['username']); ?></td></tr>
        <tr><th>Full Name</th><td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td></tr>
        <tr><th>Email</th><td><?php echo htmlspecialchars($user['email']); ?></td></tr>
        <tr><th>Gender</th><td><?php echo htmlspecialchars($user['gender']); ?></td></tr>
    </table>
    <div class="buttons">
    <form action="update_user.php" method="POST" >
    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
    <button type="submit" class="form-button">Update Info</button>
</form>
    <form action="delete_user.php" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete your account?');">
        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
        <button type="submit" class="delete-btn">Delete Account</button>
    </form>
    </div>
</section>
<section class="user-info">
    <h2 class="section-title">Your Membership</h2>
    <?php if ($membership){ ?>
        <div class="membership-card">
            <h3><?php echo htmlspecialchars($membership['name']); ?></h3>
            <p><strong>Price:</strong> $<?php echo htmlspecialchars($membership['price']); ?></p>
            <ul>
                <?php
                $details = explode(' - ', $membership['details']);
                foreach ($details as $detail) {
                     echo '<li>' . htmlspecialchars($detail) . '</li>';
                }
                ?>
            </ul>
            <form action="change_membership.php" method="POST" >
                <button class="form-button">Change Membership</button>
            </form>
            <form action="cancel_membership.php" method="POST"  onsubmit="return confirm('Are you sure you want to cancel your membership?');">
                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                <button class="delete-btn">Cancel Membership</button>
            </form>
        </div>
    <?php }else{?>
        <p>You don't have a membership yet. <a href="joinus.php">Join now!</a></p>
    <?php } ?>
</section>
<section class="user-info">
    <h2 class="section-title">Your Courses</h2>
    <?php if (count($courses_data) > 0) { ?>
        <div id="coursesCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php
                $active = 'active';
                foreach ($courses_data as $course) {
                ?>
                    <div class="carousel-item <?php echo $active; ?>">
                        <div >
                            <h4><?php echo htmlspecialchars($course['name']); ?></h4>
                            <p><?php echo htmlspecialchars($course['details']); ?></p>
                            <p><strong>Price:</strong> $<?php echo htmlspecialchars($course['price']); ?></p>
                        </div>
                    </div>
                <?php
                    $active = '';
                }
                ?>
            </div>
            <button class="carousel-control-prev" type="button"
                    data-bs-target="#coursesCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button"
                    data-bs-target="#coursesCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    <?php } else { ?>
        <p>You are not currently enrolled in any courses. <a href="joinus.php#courses">Enroll now</a></p>
    <?php } ?>
</section>
  <section class="section" id="contact" >
      <h2 class="section-title">Contact Us</h2>
      <div class="social-links">
        <a href="tel:+962791002972" class="social-link"
          ><div class="icon-circle"><i class="fas fa-phone"></i></div>
          <span>Phone: +962791002972</span></a
        >
        <a
          href="https://www.linkedin.com/school/al-hussein-technical-university-htu/"
          class="social-link"
          target="_blank"
          ><div class="icon-circle"><i class="fab fa-linkedin"></i></div>
          <span>LinkedIn</span></a
        >
        <a
          href="https://www.facebook.com/HTUjo"
          class="social-link"
          target="_blank"
          ><div class="icon-circle"><i class="fab fa-facebook"></i></div>
          <span>Facebook</span></a
        >
        <a
          href="https://www.instagram.com/htujo/"
          class="social-link"
          target="_blank"
          ><div class="icon-circle"><i class="fab fa-instagram"></i></div>
          <span>Instagram</span></a
        >
        <a
          href="https://maps.app.goo.gl/5qJSvjYE1oDikXyM8"
          class="social-link"
          target="_blank"
          ><div class="icon-circle"><i class="fa-solid fa-map"></i></div
        ><span>Location</span></a>
      </div>
    </section>
     <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script src="javascript/javascript.js"></script>
</body>
</html>