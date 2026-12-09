<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Website</title>
<style>
  body { margin: 0; font-family: Arial, sans-serif; display: flex; background-color: #f4f6f9; }
  .sidebar { width: 220px; min-height: 100vh; background-color: #2c3e50; padding-top: 20px; }
  .sidebar a { display: block; color: white; padding: 15px 20px; text-decoration: none; font-size: 16px; }
  .sidebar a:hover { background-color: #34495e; }
  .content { padding: 30px; flex: 1; }
</style>
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="content">
    <h1>Welcome!</h1>
    <p>This is the Home page of my PHP website. Click on the <b>Services</b> menu on the left.</p>
  </div>

</body>
</html>
