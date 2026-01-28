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
    <meta name="description" content="Meet our expert coaches, view class timetables, and contact Martial Arts HTU. Certified trainers with strong backgrounds in training and competition.">
    <meta name="robots" content="index, follow">
    <title>About Us | Martial Arts HTU Coaches & Class Schedule</title>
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
<body class="body gym">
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
    <br> <br> <br>
    <div class="gym-image">
  <img src="images/gym.png" alt="Gym Banner" >
</div>
    <section id="our-coaches">
      <h2 class="section-title">Our Coaches</h2>
      <div id="coaches-table">
        <table border="1" >
          <tr>
            <th class="table-head">Name</th>
            <th class="table-head">Role</th>
            <th class="table-head">Qualifications</th>
          </tr>
          <?php
             $sql="SELECT * FROM coaches";
             $result=mysqli_query($con,$sql);
             while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['role']) . "</td>";
            echo "<td>" . htmlspecialchars($row['qualifications']) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
   </div>
    </section>
    <br>
    <section id="timetable">
      <h2 class="section-title">Classes Timetable</h2>
      <div id="classes">
      <?php
      $sql = "SELECT * FROM class_timetable ORDER BY id";
      $result = mysqli_query($con, $sql);
      echo '<table border="1">';
      echo '<tr><th>Time</th><th>Monday</th><th>Tuesday</th><th>Wednesday</th><th>Thursday</th><th>Friday</th><th>Saturday</th><th>Sunday</th></tr>';
      while($row = mysqli_fetch_assoc($result)) {
          echo '<tr>';
          echo '<td>' . htmlspecialchars($row['time_slot']) . '</td>';
          echo '<td>' . htmlspecialchars($row['monday']) . '</td>';
          echo '<td>' . htmlspecialchars($row['tuesday']) . '</td>';
          echo '<td>' . htmlspecialchars($row['wednesday']) . '</td>';
          echo '<td>' . htmlspecialchars($row['thursday']) . '</td>';
          echo '<td>' . htmlspecialchars($row['friday']) . '</td>';
          echo '<td>' . htmlspecialchars($row['saturday']) . '</td>';
          echo '<td>' . htmlspecialchars($row['sunday']) . '</td>';
          echo '</tr>';
      }
      echo '</table>';
      ?>
      </div>
    </section>
    <div class="join-btn-container">
    <a href="joinus.php" class="join-btn">Interested? Join a class</a>
</div>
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
    <script src="javascript/javascript.js"></script>
</body>
</html>