<?php
session_start();
if (!isset($_SESSION["email"]) || $_SESSION["role"] !== "customer") {
    header("Location: login.php");
    exit();
}
$host = "localhost";
$db = "valet_system";
$user = "root";
$pass = "";

// Connect to DB
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch current user info if not already in session
if (!isset($_SESSION["name"])) {
    $stmt = $conn->prepare("SELECT name FROM users WHERE email = ?");
    $stmt->bind_param("s", $_SESSION["email"]);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($user = $result->fetch_assoc()) {
        $_SESSION["name"] = $user["name"];
    }
    $stmt->close();
}

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $newName = trim($_POST["name"]);
    $newPassword = trim($_POST["password"]);

    // Update name and password if provided
    if (!empty($newPassword)) {
        $stmt = $conn->prepare("UPDATE users SET name = ?, password = ? WHERE email = ?");
        $stmt->bind_param("sss", $newName, $newPassword, $_SESSION["email"]);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name = ? WHERE email = ?");
        $stmt->bind_param("ss", $newName, $_SESSION["email"]);
    }

    if ($stmt->execute()) {
        $_SESSION["name"] = $newName;
        echo "<script>alert('Profile updated successfully!');</script>";
    } else {
        echo "<script>alert('Failed to update profile.');</script>";
    }

    $stmt->close();
}

$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile | Valet AI System</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #ecf0f1, #f9fbfd);
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 500px;
      margin: 60px auto;
      background: white;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      padding: 40px;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2c3e50;
    }

    label {
      font-weight: 600;
      display: block;
      margin-top: 15px;
      margin-bottom: 5px;
      color: #333;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 15px;
      box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
      transition: border-color 0.3s;
    }

    input:focus {
      border-color: #3498db;
      outline: none;
    }

    button {
      width: 100%;
      margin-top: 25px;
      background: #3498db;
      color: white;
      padding: 14px;
      font-size: 16px;
      font-weight: 600;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    button:hover {
      background: #2980b9;
      transform: translateY(-2px);
    }

    .info {
      font-size: 14px;
      color: #777;
      margin-top: 10px;
      text-align: center;
    }

    @media (max-width: 600px) {
      .container {
        margin: 30px 20px;
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>
<div class="container">
  <h2>Edit Profile</h2>
  <form method="POST">
    <label for="name">Name</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($_SESSION['name']); ?>">

    <label for="email">Email</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" disabled>

    <label for="password">New Password</label>
    <input type="password" name="password" placeholder="Leave blank to keep current">

    <button type="submit">Update Profile</button>
    <p class="info">Only password and name can be updated. Email is permanent.</p>
  </form>
</div>

</body>
</html>
