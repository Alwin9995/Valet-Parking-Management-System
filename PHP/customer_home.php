<?php
session_start();

$host = "localhost";
$dbname = "valet_system";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION["email"]) || $_SESSION["role"] !== "customer") {
    header("Location: login.php");
    exit();
}

$contact = $_SESSION["contact"];

$stmt = $conn->prepare("SELECT * FROM vehicle_checkins 
                        WHERE contact = ? 
                          AND status != 'completed' 
                        ORDER BY id DESC 
                        LIMIT 1");


$stmt->bind_param("i", $contact);
$stmt->execute();
$vehicle = $stmt->get_result()->fetch_assoc();

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard | Valet AI System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Lato:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        :root {
            /* Color Palette */
            --primary-blue: #3498db;
            --secondary-dark-blue: #2980b9;
            --accent-yellow: #f1c40f;
            --text-dark: #2c3e50;
            --text-medium: #555;
            --text-light: #888;
            --bg-light: #f4f6f8;
            --bg-gradient-start: #eef1f6;
            --bg-gradient-end: #dce4ee;
            --card-bg: #ffffff;
            --header-bg: #2c3e50;
            --border-light: #e0e6ee;
            --shadow-light: rgba(0, 0, 0, 0.08);
            --shadow-medium: rgba(0, 0, 0, 0.12);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--bg-gradient-start), var(--bg-gradient-end));
            margin: 0;
            padding: 0;
            color: var(--text-dark);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background: var(--header-bg);
            color: var(--white);
            padding: 15px 40px; /* Adjusted padding */
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px var(--shadow-medium); /* Enhanced shadow */
            position: sticky; /* Make header sticky */
            top: 0;
            z-index: 1000; /* Ensure it stays on top */
        }

        header .logo {
            font-size: 1.8em;
            font-weight: 700;
            color: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        header .logo i {
            margin-right: 10px;
            color: var(--accent-yellow); /* Accent color for logo icon */
        }

        nav a {
            color:white;
            margin-left: 25px; /* Increased spacing */
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease-in-out, transform 0.2s ease-in-out; /* Smooth transitions */
            position: relative; /* For underline effect */
            padding-bottom: 5px; /* Space for underline */
        }

        nav a::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background-color: var(--accent-yellow);
            transition: width 0.3s ease-in-out;
        }

        nav a:hover {
            color: var(--accent-yellow);
            transform: translateY(-2px); /* Slight lift on hover */
        }

        nav a:hover::after {
            width: 100%;
        }

        .container {
            flex-grow: 1; /* Allow container to grow and push footer down */
            max-width: 1200px; /* Slightly wider container */
            margin: 60px auto; /* More vertical margin */
            padding: 0 30px; /* Horizontal padding */
            text-align: center;
        }

        .welcome {
            margin-bottom: 50px; /* Increased margin */
            animation: slideInUp 0.8s ease-out forwards;
            opacity: 0; /* Start hidden for animation */
        }
       .card-big {
  background-color: var(--card-bg);
  border-radius: 18px;
  box-shadow: 0 8px 25px var(--shadow-light);
  padding: 35px;
  max-width: 800px;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
  border: 1px solid var(--border-light);
}

.card-big:hover {
  transform: translateY(-6px);
  box-shadow: 0 15px 40px var(--shadow-medium);
}

.card-big h2 {
  font-size: 1.8em;
  margin-bottom: 20px;
  color: var(--text-dark);
}

.card-big p {
  color: var(--text-medium);
  font-size: 1em;
  margin: 8px 0;
  font-family: 'Lato', sans-serif;
}

.card-big form {
  width: 100%;
  margin-top: 25px;
  display: flex;
  justify-content: center;
}

.card-big .btn-retrieve {
  padding: 12px 30px;
  background-color: #27ae60;
  color: white;
  border: none;
  border-radius: 50px;
  font-size: 1em;
  font-weight: 600;
  cursor: pointer;
  box-shadow: 0 4px 10px rgba(39, 174, 96, 0.2);
  transition: background-color 0.3s, transform 0.2s, box-shadow 0.3s;
}

.card-big .btn-retrieve:hover {
  background-color: #1f8f4d;
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(39, 174, 96, 0.3);
}
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .welcome h2 {
            font-size: 3.2em; /* Larger welcome heading */
            color: var(--text-dark);
            margin-bottom: 10px;
            font-weight: 700;
            letter-spacing: -0.5px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap; /* Allow wrapping on small screens */
        }

        .welcome h2 .emoji {
            font-size: 0.9em;
            margin-left: 10px;
            animation: wave 2s infinite ease-in-out; /* Waving hand animation */
            display: inline-block; /* For transform to work */
        }

        @keyframes wave {
            0% { transform: rotate(0deg); }
            15% { transform: rotate(14deg); }
            30% { transform: rotate(-8deg); }
            45% { transform: rotate(14deg); }
            60% { transform: rotate(-4deg); }
            75% { transform: rotate(10deg); }
            100% { transform: rotate(0deg); }
        }


        .welcome p {
            font-size: 1.2em;
            color: var(--text-medium);
            max-width: 700px;
            margin: 0 auto;
            font-family: 'Lato', sans-serif; /* Different font for body text */
        }

        .cards {
            display: grid; /* Use CSS Grid for better layout control */
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); /* Responsive grid */
            gap: 30px;
            margin-top: 40px;
            animation: fadeIn 1s ease-out 0.3s forwards; /* Delayed fade in */
            opacity: 0; /* Start hidden for animation */
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .card {
            background-color: var(--card-bg);
            border-radius: 18px; /* More rounded corners */
            box-shadow: 0 8px 25px var(--shadow-light); /* Softer, deeper shadow */
            padding: 35px; /* Increased padding */
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
            justify-content: space-between; /* Push button to bottom */
            align-items: center;
            text-align: center;
            border: 1px solid var(--border-light); /* Subtle border */
        }

        .card:hover {
            transform: translateY(-10px); /* More pronounced lift */
            box-shadow: 0 15px 40px var(--shadow-medium); /* Stronger shadow on hover */
        }

        .card .icon {
            font-size: 3.5em; /* Larger icons */
            color: var(--primary-blue);
            margin-bottom: 20px;
            transition: color 0.3s;
        }

        .card:hover .icon {
            color: var(--accent-yellow); /* Change icon color on hover */
        }

        .card h3 {
            font-size: 1.5em;
            color: var(--text-dark);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .card p {
            color: var(--text-medium);
            font-size: 1em;
            margin-bottom: 25px; /* Space before button */
            flex-grow: 1; /* Allow paragraph to take available space */
            font-family: 'Lato', sans-serif;
        }

        .btn {
            display: inline-block;
            margin-top: auto; /* Push button to bottom of card */
            padding: 12px 28px;
            background-color: var(--primary-blue);
            color: var(--white);
            text-decoration: none;
            border-radius: 50px; /* Pill-shaped button */
            font-weight: 600;
            font-size: 1.05em;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.2); /* Subtle button shadow */
        }

        .btn:hover {
            background-color: var(--secondary-dark-blue);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 123, 255, 0.3);
        }

        footer {
            margin-top: 80px; /* More space above footer */
            text-align: center;
            padding: 30px;
            color: var(--text-light);
            font-size: 0.9em;
            background-color: var(--bg-light); /* Light background for footer */
            border-top: 1px solid var(--border-light);
            box-shadow: 0 -2px 10px rgba(0,0,0,0.05); /* Subtle shadow above footer */
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            header {
                padding: 15px 20px;
            }
            nav a {
                margin-left: 15px;
            }
            .container {
                margin: 40px auto;
                padding: 0 20px;
            }
            .welcome h2 {
                font-size: 2.5em;
            }
            .welcome p {
                font-size: 1.1em;
            }
            .cards {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 25px;
            }
            .card {
                padding: 30px;
            }
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                align-items: flex-start;
                padding: 20px;
            }
            header .logo {
                margin-bottom: 15px;
            }
            nav {
                width: 100%;
                display: flex;
                justify-content: space-around; /* Distribute links evenly */
                margin-top: 10px;
            }
            nav a {
                margin: 0 10px;
                font-size: 0.9em;
                padding-bottom: 3px;
            }
            .welcome h2 {
                font-size: 2em;
                justify-content: center; /* Center heading and emoji */
            }
            .welcome p {
                font-size: 1em;
            }
            .cards {
                grid-template-columns: 1fr; /* Stack cards on very small screens */
                gap: 20px;
            }
            .card {
                width: 90%; /* Occupy more width */
                max-width: 350px; /* Limit max width for cards */
                margin: 0 auto; /* Center individual cards */
            }
            footer {
                margin-top: 40px;
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            header .logo {
                font-size: 1.5em;
            }
            nav a {
                font-size: 0.85em;
                margin: 0 5px;
            }
            .welcome h2 {
                font-size: 1.8em;
            }
            .welcome p {
                font-size: 0.95em;
            }
            .card h3 {
                font-size: 1.3em;
            }
            .btn {
                padding: 10px 20px;
                font-size: 0.95em;
            }
        }
    </style>
</head>
<body>

<header>
    <a href="customer_home.php" class="logo">
        <i class="fas fa-parking"></i><p style="color: white;margin:0;">Valet AI</p> 
    </a>
    <nav>
        <a href="notifications.php">Status</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <div class="welcome">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION["email"]);?> <span class="emoji">👋</span></h2>
        <p>Enjoy your seamless valet experience with smart tools and real-time insights.</p>
    </div>
    
    <?php if ($vehicle && in_array($vehicle['status'], ["entered", "Parked"])): ?>
        <div class="card-big">
            <h2>🚗 Vehicle Status</h2>
            <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($vehicle['vehicle_number']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($vehicle['status']); ?></p>
            <p><strong>Check-In Date and Time:</strong> <?php echo htmlspecialchars($vehicle['checkin_time']); ?></p>
            <p><strong>Model:</strong> <?php echo htmlspecialchars($vehicle['vehicle_type']); ?></p>

            <form method="POST" action="payment.php">
                <input type="hidden" name="contact" value="<?php echo htmlspecialchars($vehicle['contact']); ?>">
                <input type="hidden" name="vehicle_number" value="<?php echo htmlspecialchars($vehicle['vehicle_number']); ?>">
                <button class="btn-retrieve" type="submit">Request Retrieval</button>
            </form>
        </div>

    <?php elseif ($vehicle && $vehicle['status'] == "requested"): ?>
        <div class="card-big">
            <h2>🔄 Retrieval Requested</h2>
            <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($vehicle['vehicle_number']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($vehicle['status']); ?></p>
            <p>Your retrieval request has been submitted. Our staff will retrieve your vehicle shortly.</p>
            <p>If you have any urgent request, please contact the front desk.</p>
        </div>
    <?php elseif ($vehicle && $vehicle['status'] == "retrieved"): ?>
        <div class="card-big">
            <h2>🔄 Retrieval Requested</h2>
            <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($vehicle['vehicle_number']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($vehicle['status']); ?></p>
            <p>Your vehicle has been requested to be retrieved.</p>
            <p>Please come to the retrieval area fastly.</p>
        </div>
        <?php elseif ($vehicle && $vehicle['status'] == "reached"): ?>
        <div class="card-big">
            <h2>🔄 Retrieval Requested</h2>
            <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($vehicle['vehicle_number']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($vehicle['status']); ?></p>
            <p>Your vehicle has been reached the retrievel area.</p>
            <p>Please come to the retrieval area fastly.</p>
        </div>
    <?php else: ?>
        <!-- <div class="card-big">
            <h2>🚘 No Vehicle Found</h2>
            <p>You haven’t checked in any vehicle yet.</p>
            <p>Click below to add your vehicle to the valet system.</p>
            <a href="checkin.php" class="btn-retrieve" style="background-color:#3498db;">Add Vehicle</a>
        </div> -->
    <?php endif; ?>


    <div class="cards">
     
        <div class="card">
            <i class="fas fa-history icon"></i>
            <h3>Booking History</h3>
            <p>Review all your past valet sessions, including dates and vehicle details.</p>
            <a href="booking_history.php" class="btn">View History</a>
        </div>
        <div class="card">
            <i class="fas fa-bell icon"></i>
            <h3>Status Notifications</h3>
            <p>Get real-time updates on vehicle movement, readiness, and alerts.</p>
            <a href="notifications.php" class="btn">View Notifications</a>
        </div>
        <div class="card">
            <i class="fas fa-user-cog icon"></i>
            <h3>Profile Management</h3>
            <p>Update your account details, manage vehicles, and change password.</p>
            <a href="profile.php" class="btn">Manage Profile</a>
        </div>
        <div class="card">
            <i class="fas fa-receipt icon"></i>
            <h3>Digital Receipts & Billing</h3>
            <p>Access and download digital receipts for all your completed services.</p>
            <a href="payment_receipt.php" class="btn">View Receipts</a>
        </div>
    </div>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> Valet AI System. All rights reserved.
</footer>

</body>
</html>