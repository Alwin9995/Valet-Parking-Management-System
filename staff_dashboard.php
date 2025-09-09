<?php
session_start();

if (!isset($_SESSION["email"]) || $_SESSION["role"] !== "staff") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff Dashboard | Valet AI System</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f3f5f7;
      margin: 0;
    }
    header {
      background-color: #2c3e50;
      color: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    nav a {
      color: white;
      margin-left: 20px;
      text-decoration: none;
      font-weight: 500;
    }
    .container {
      padding: 40px;
      text-align: center;
    }
    .card {
      background: white;
      padding: 25px;
      margin: auto;
      border-radius: 10px;
      max-width: 600px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h2 {
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

<header>
  <h1>Valet Staff Panel</h1>
  <nav>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<div class="container">
  <div class="card">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["email"]); ?></h2>
    <p>You can now view assigned parking tasks, update vehicle statuses, or assist with customer check-ins.</p>
    <p><strong>(Future features can include task lists, status updates, etc.)</strong></p>
  </div>
</div>

</body>
</html>
