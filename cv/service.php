<?php
include 'db.php'; // Connect to database
$message = "";

// Delete record when Delete button is clicked
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if (mysqli_query($conn, "DELETE FROM service_requests WHERE id=$id")) {
        $message = "<div class='success-msg'>Service deleted successfully!</div>";
    } else {
        $message = "<div class='error-msg'>Error deleting record: " . mysqli_error($conn) . "</div>";
    }
}

// Insert form data into database on submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $service = mysqli_real_escape_string($conn, $_POST['service']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);

    $sql = "INSERT INTO service_requests (name, email, service, details) 
            VALUES ('$name', '$email', '$service', '$details')";

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='success-msg'>Thank you, <b>$name</b>! Your service has been added.</div>";
    } else {
        $message = "<div class='error-msg'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// Fetch all records from database
$result = mysqli_query($conn, "SELECT * FROM service_requests ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Our Services</title>
<style>
  body { margin: 0; font-family: Arial, sans-serif; display: flex; background-color: #f4f6f9; }
  .sidebar { width: 220px; min-height: 100vh; background-color: #2c3e50; padding-top: 20px; }
  .sidebar a { display: block; color: white; padding: 15px 20px; text-decoration: none; font-size: 16px; }
  .sidebar a:hover { background-color: #34495e; }
  .content { padding: 30px; flex: 1; }

  .service-section { margin-bottom: 40px; }
  .service-grid { display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px; }
  .service-card {
    background: white; border: 1px solid #ddd; border-top: 4px solid #2c3e50;
    border-radius: 8px; padding: 20px; width: 280px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);
  }
  .service-card h3 { margin: 0 0 10px 0; color: #2c3e50; }
  .service-card p { color: #555; font-size: 14px; line-height: 1.5; }
  .service-card .meta { margin-top: 15px; padding-top: 10px; border-top: 1px solid #eee; font-size: 12px; color: #888; }

  /* Edit & Delete Buttons */
  .card-actions { margin-top: 15px; display: flex; gap: 10px; }
  .btn-edit {
    background-color: #2980b9; color: white; padding: 6px 12px; text-decoration: none;
    border-radius: 4px; font-size: 13px;
  }
  .btn-edit:hover { background-color: #1f6391; }
  .btn-delete {
    background-color: #c0392b; color: white; padding: 6px 12px; text-decoration: none;
    border-radius: 4px; font-size: 13px;
  }
  .btn-delete:hover { background-color: #962d22; }

  /* Form Styling */
  .form-box { max-width: 400px; background: white; padding: 20px; border-radius: 8px; border: 1px solid #ddd; }
  .form-box label { display: block; margin-top: 10px; font-weight: bold; }
  .form-box input, .form-box select, .form-box textarea {
    width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
  }
  .form-box button {
    margin-top: 15px; padding: 10px 20px; background-color: #2c3e50;
    color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;
  }
  .form-box button:hover { background-color: #34495e; }
  .success-msg { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
  .error-msg { background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
</style>
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="content">
    
    <?php echo $message; ?>

    <!-- Website Service Section -->
    <div class="service-section">
      <h1>Our Services</h1>
      <p>Here are the services currently listed in our database:</p>

      <div class="service-grid">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='service-card'>
                        <h3>" . htmlspecialchars($row['service']) . "</h3>
                        <p>" . htmlspecialchars($row['details']) . "</p>
                        <div class='meta'>
                          <strong>Client:</strong> " . htmlspecialchars($row['name']) . "<br>
                          <strong>Email:</strong> " . htmlspecialchars($row['email']) . "
                        </div>
                        <div class='card-actions'>
                          <a href='edit.php?id=" . $row['id'] . "' class='btn-edit'>Edit</a>
                          <a href='service.php?delete=" . $row['id'] . "' class='btn-delete' onclick=\"return confirm('Are you sure you want to delete this?');\">Delete</a>
                        </div>
                      </div>";
            }
        } else {
            echo "<p>No services found in the database yet. Add one below!</p>";
        }
        ?>
      </div>
    </div>

    <hr style="border: 0; border-top: 1px solid #ccc; margin: 30px 0;">

    <!-- Add New Service Form -->
    <div class="form-box">
      <h2>Add / Request a Service</h2>
      <form method="POST" action="">
        <label>Your Name:</label>
        <input type="text" name="name" placeholder="Enter your name" required>

        <label>Email Address:</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label>Select Service:</label>
        <select name="service" required>
          <option value="">-- Choose a Service --</option>
          <option value="Web Design">Web Design</option>
          <option value="Graphic Design">Graphic Design</option>
          <option value="Digital Marketing">Digital Marketing</option>
        </select>

        <label>Service Details:</label>
        <textarea name="details" rows="4" placeholder="Write service description..." required></textarea>

        <button type="submit">Add Service</button>
      </form>
    </div>

  </div>

</body>
</html>



