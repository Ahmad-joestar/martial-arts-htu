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

if (isset($_POST['add_slot'])) {
    $time_slot = mysqli_real_escape_string($con, $_POST['time_slot']);
    
    $sql = "INSERT INTO class_timetable (time_slot) VALUES (?)";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $time_slot);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success_message'] = 'Time slot added successfully.';
        header("Location: manage_classes.php");
        exit();
    } else {
        $_SESSION['error_message'] = 'Error adding time slot: ' . mysqli_error($con);
    }
    mysqli_stmt_close($stmt);
}

if (isset($_POST['update_class'])) {
    $time_slot_id = (int)$_POST['time_slot_id'];
    $day = mysqli_real_escape_string($con, $_POST['day']);
    $class_name = mysqli_real_escape_string($con, $_POST['class_name']);
    
    $valid_days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
    if (!in_array($day, $valid_days)) {
        $_SESSION['error_message'] = 'Invalid day specified.';
        header("Location: manage_classes.php");
        exit();
    }
    
    $sql = "UPDATE class_timetable SET $day = ? WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "si", $class_name, $time_slot_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success_message'] = 'Class updated successfully.';
        header("Location: manage_classes.php");
        exit();
    } else {
        $_SESSION['error_message'] = 'Error updating class: ' . mysqli_error($con);
    }
    mysqli_stmt_close($stmt);
}

if (isset($_POST['delete_class'])) {
    $time_slot_id = (int)$_POST['time_slot_id'];
    $day = mysqli_real_escape_string($con, $_POST['day']);
    
    $valid_days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
    if (!in_array($day, $valid_days)) {
        $_SESSION['error_message'] = 'Invalid day specified.';
        header("Location: manage_classes.php");
        exit();
    }
    
    $sql = "UPDATE class_timetable SET $day = '' WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $time_slot_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success_message'] = 'Class deleted successfully.';
        header("Location: manage_classes.php");
        exit();
    } else {
        $_SESSION['error_message'] = 'Error deleting class: ' . mysqli_error($con);
    }
    mysqli_stmt_close($stmt);
}

if (isset($_POST['delete_slot'])) {
    $time_slot_id = (int)$_POST['time_slot_id'];
    
    $sql = "DELETE FROM class_timetable WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $time_slot_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success_message'] = 'Time slot deleted successfully.';
        header("Location: manage_classes.php");
        exit();
    } else {
        $_SESSION['error_message'] = 'Error deleting time slot: ' . mysqli_error($con);
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Class Timetable Management</title>    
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

<section id="timetable">
    <h2 class="section-title">Classes Timetable</h2>
    <div id="classes">
        <?php
        $sql = "SELECT * FROM class_timetable ORDER BY id";
        $result = mysqli_query($con, $sql);

        echo '<table border="1" style="width:100%; text-align:center;">';
        echo '<tr><th>Time</th><th>Monday</th><th>Tuesday</th><th>Wednesday</th><th>Thursday</th><th>Friday</th><th>Saturday</th><th>Sunday</th><th>Actions</th></tr>';
        
        while($row = mysqli_fetch_assoc($result)) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($row['time_slot']) . '</td>';

            $days = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];

            foreach ($days as $day) {
                echo '<td>';
                echo htmlspecialchars($row[$day]);

                echo '<form method="POST" style="margin-top:5px;">';
                echo '<input type="hidden" name="time_slot_id" value="' . htmlspecialchars($row['id']) . '">';
                echo '<input type="hidden" name="day" value="' . htmlspecialchars($day) . '">';
                echo '<input type="text" name="class_name" placeholder="New Class" required>';
                echo '<button type="submit" name="update_class">Edit</button>';
                echo '</form>';

                echo '<form method="POST" style="margin-top:5px;">';
                echo '<input type="hidden" name="time_slot_id" value="' . htmlspecialchars($row['id']) . '">';
                echo '<input type="hidden" name="day" value="' . htmlspecialchars($day) . '">';
                echo '<button type="submit" name="delete_class">Delete</button>';
                echo '</form>';

                echo '</td>';
            }
            echo '<td>';
            echo '<form method="POST" onsubmit="return confirm(\'Delete this entire time slot?\');">';
            echo '<input type="hidden" name="time_slot_id" value="' . htmlspecialchars($row['id']) . '">';
            echo '<button type="submit" name="delete_slot" class="btn btn-danger btn-sm">Delete Slot</button>';
            echo '</form>';
            echo '</td>';

            echo '</tr>';
        }

        echo '</table>';
        ?>

        <div class="sign" >
            <fieldset>
                <form method="POST">
                    <h3>Add a New Time Slot</h3>
                    <input type="text" name="time_slot" placeholder="e.g., 06:00-07:30" required>
                    <button type="submit" name="add_slot">Add Slot</button>
                </form>
            </fieldset>
        </div>
    </div>
</section>

<script src="../javascript/javascript.js"></script>
</body>
</html>