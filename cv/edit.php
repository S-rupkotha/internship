<?php
include 'db.php';

// Get record ID from URL
if (!isset($_GET['id'])) {
    header("Location: service.php");
    exit();
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM service_requests WHERE id=$id");
$row = mysqli_fetch_assoc($result);

// Update record when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $service = mysqli_real_escape_string($conn, $_POST['service']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);

    $sql = "UPDATE service_requests SET 
            name='$name', email='$email', service='$service', details='$details' 
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: service.php"); // Go back to service page after update
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Service</title>
<style>
  body { margin: 0; font-family: Arial, sans-serif; display: flex; background-color: #f4f6f9; }
  .sidebar { width: 220px; min-height: 100vh; background-color: #2c3e50; padding-top: 20px; }
  .sidebar a { display: block; color: white; padding: 15px 20px; text-decoration: none; font-size: 16px; }
  .sidebar a:hover { background-color: #34495e; }
  .content { padding: 30px; flex: 1; }

  .form-box { max-width: 400px; background: white; padding: 20px; border-radius: 8px; border: 1px solid #ddd; }
  .form-box label { display: block; margin-top: 10px; font-weight: bold; }
  .form-box input, .form-box select, .form-box textarea {
    width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
  }
  .form-box button {
    margin-top: 15px; padding: 10px 20px; background-color: #27ae60;
    color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;
  }
  .form-box button:hover { background-color: #219150; }
  .btn-cancel {
    display: inline-block; margin-left: 10px; color: #555; text-decoration: none; font-size: 14px;
  }
</style>
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="content">
    <div class="form-box">
      <h2>Edit Service</h2>
      <form method="POST" action="">
        <label>Your Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>

        <label>Email Address:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>

        <label>Select Service:</label>
        <select name="service" required>
          <option value="Web Design" <?php if($row['service']=="Web Design") echo "selected"; ?>>Web Design</option>
          <option value="Graphic Design" <?php if($row['service']=="Graphic Design") echo "selected"; ?>>Graphic Design</option>
          <option value="Digital Marketing" <?php if($row['service']=="Digital Marketing") echo "selected"; ?>>Digital Marketing</option>
        </select>

        <label>Service Details:</label>
        <textarea name="details" rows="4" required><?php echo htmlspecialchars($row['details']); ?></textarea>

        <button type="submit">Update Service</button>
        <a href="service.php" class="btn-cancel">Cancel</a>
      </form>
    </div>
  </div>

</body>
</html>
