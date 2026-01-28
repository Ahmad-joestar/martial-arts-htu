<?php 
session_start();
include 'connect.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
  
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Martial Arts HTU - Premier martial arts training center offering Jiu-Jitsu, Judo, Karate, and Muay Thai classes. Expert trainers, flexible schedules, and modern facilities.">
    <meta name="keywords" content="martial arts, gym, fitness, Jiu-Jitsu, Judo, Karate, Muay Thai, training, self-defense">
    <meta name="robots" content="index, follow">
    <title>Martial Arts HTU | Premium Martial Arts Training Center</title>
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
    <br><br><br>
<div class="gym-image">
  <img src="images/gym.png" alt="Gym Banner" >
</div>
    <div
      id="carouselExampleAutoplaying"
      class="carousel slide"
      data-bs-ride="carousel"
    >
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="images/taekwondo.jpg" class="d-block w-100" alt="..." />
        </div>
        <div class="carousel-item">
          <img src="images/muay-thai.jpg" class="d-block w-100" alt="..." />
        </div>
        <div class="carousel-item">
          <img src="images/karate.jpg" class="d-block w-100" alt="..." />
        </div>
      </div>
      <button
        class="carousel-control-prev"
        type="button"
        data-bs-target="#carouselExampleAutoplaying"
        data-bs-slide="prev"
      >
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button
        class="carousel-control-next"
        type="button"
        data-bs-target="#carouselExampleAutoplaying"
        data-bs-slide="next"
      >
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
    <br /><br />
    <section id="about-us" class="section">
      <h2 class="section-title about-us">About Us</h2>
      <div class="about-us">
        <p>
          Martial Arts HTU was established in 2020 with the goal of providing
          structured, high-quality martial arts training for all ages. We offer
          daily classes starting from 6:00 AM until 9:00 PM, allowing our
          members to train at times that fit their schedules. Our programs
          include Jiu-Jitsu, Judo, Karate, and Muay Thai, led by experienced and
          qualified coaches. We welcome both kids and adults, whether you are
          training for fitness, self-defense, or skill development. For those
          seeking focused progress, personal training sessions are also
          available. At Martial Arts HTU, we prioritize proper technique,
          discipline, and safety, while providing high-quality equipment and a
          professional training environment.
        </p>
      </div>
    </section>
    <section id="why-us" class="section">
      <h2 class="section-title">Why Us?</h2>
      <div class="container">
        <div class="reason">
          <h3>Proven Trainers</h3>
          <p>
            Our coaches are certified professionals with strong backgrounds in
            both training and competition. They focus on proper technique,
            discipline, and continuous improvement to ensure safe and effective
            training.
          </p>
          <button id="trainer-btn" class="reason-btn">
            Learn more about our trainers
          </button>
        </div>
        <div class="reason">
          <h3>Flexible Scheduling</h3>
          <p>
            We understand that time can be a challenge. That's why our classes
            run from 6:00 AM to 9:00 PM, allowing you to train before work,
            after school, or in the evening.
          </p>
          <button id="sched-btn" class="reason-btn">View our schedule</button>
        </div>
        <div class="reason">
          <h3>Quality Equipment & Facilities</h3>
          <p>
            Our gym is equipped with modern, well-maintained training equipment
            suitable for all skill levels. We prioritize cleanliness, safety,
            and comfort to provide an optimal training environment.
          </p>
        </div>
        <div class="reason">
          <h3>Advanced & Structured Training</h3>
          <p>
            We offer structured training programs across multiple martial arts
            disciplines. Our approach builds physical strength, confidence,
            discipline, and long-term skill development.
          </p>
        </div>
      </div>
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