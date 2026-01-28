<?php 
session_start();
include 'connect.php';

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 3600)) {
    session_unset();
    session_destroy();
}
$_SESSION['last_activity'] = time();
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Join Martial Arts HTU today! Choose from our flexible memberships and specialist courses. Start your martial arts journey with expert guidance.">
    <meta name="robots" content="index, follow">
    <title>Join Martial Arts HTU | Memberships & Courses</title>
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
            echo '<form action="addmembership.php" method="POST">';
            echo '<input type="hidden" name="membership_id" value="' . $row['id'] . '">';
            echo '<button type="submit">Add Membership</button>';
            echo '</form>';
        } elseif (!isset($_SESSION['username'])) {
             echo '<form action="signin.php" >';
            echo '<button type="submit">Login to add a membership</button>';
        }
        echo '</div>';
    }
    ?>
      </div>
    </section>
    <br><br>
    <section id="courses" class="section">
          <h2 class="section-title">Our Specialist Courses and Training</h2>
          <div class="container">
            <?php
    $sql = "SELECT * FROM courses ORDER BY id";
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
            echo '<form action="addcourse.php" method="POST">';
            echo '<input type="hidden" name="course_id" value="' . $row['id'] . '">';
            echo '<button type="submit">Add Course</button>';
            echo '</form>';
        } elseif (!isset($_SESSION['username'])) {
            echo '<form action="signin.php" >';
            echo '<button type="submit">Login to add course</button>';
        }
        echo '</div>';
    }
    ?>
      </div>
    </section>
    <br>
    <div class="join-btn-container">
    <a href="aboutus.php#timetable" class="join-btn">Learn more about our schedule</a>
</div><br>
    <section class="section" id="contact">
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
    <script src="javascript/javascript.js"></script>
   </body>
</html>