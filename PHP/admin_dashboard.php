<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection settings
$servername = "localhost";
$username = "root"; // Change if needed
$password = "";     // Change if needed
$dbname = "valet_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();

// Security check: Redirect if not logged in or not an admin
if (!isset($_SESSION["email"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php"); // Redirect to login page
    exit();
}

// Fetch all vehicle check-in records for the table
$sql_checkins = "SELECT * FROM vehicle_checkins ORDER BY checkin_time DESC";
$result_checkins = $conn->query($sql_checkins);

$today_entries = 0;
$yesterday_entries = 0;
$last_7_days_entries = 3;
$total_vehicle_entries = 8;
$total_registered_users = 2;
$listed_categories = 3;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- FullCalendar CDN -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Valet AI System</title>
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        :root {
            /* Color Palette */
            --primary-blue: #3498db;
            --secondary-dark-blue: #2980b9;
            --header-bg: #2c3e50;
            --sidebar-bg: #34495e;
            --sidebar-hover: #4a657e;
            --accent-green: #27ae60;
            --accent-purple: #9b59b6;
            --accent-orange: #e67e22;
            --accent-red: #e74c3c;
            --text-dark: #333c4e;
            --text-medium: #6a7b8e;
            --text-light: #abb7c7;
            --white: #ffffff;
            --bg-light-grey: #f0f2f5;
            --card-bg: #ffffff;
            --border-light: #e0e6ee;
            --shadow-light: rgba(0, 0, 0, 0.08);
            --shadow-medium: rgba(0, 0, 0, 0.12);
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            display: flex; /* Use flexbox for sidebar and main content layout */
            min-height: 100vh;
            background-color: var(--bg-light-grey);
            color: var(--text-dark);
        }

        /* Sidebar Styling */
        .sidebar {
            width: 250px;
            background: var(--sidebar-bg);
            color: var(--white);
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            position: sticky; /* Keep sidebar in place on scroll */
            top: 0;
            height: 100vh; /* Full height */
            z-index: 100;
        }

        .sidebar h2 {
            text-align: center;
            font-size: 1.8em;
            font-weight: 700;
            margin-bottom: 30px;
            color: var(--primary-blue); /* Admin title in primary blue */
        }

        .sidebar nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar nav li {
            margin-bottom: 5px;
        }

        .sidebar nav a {
            display: flex;
            align-items: center;
            padding: 12px 25px;
            color: var(--text-light); /* Lighter text for normal state */
            text-decoration: none;
            font-weight: 500;
            font-size: 1em;
            transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
        }

        .sidebar nav a i {
            margin-right: 15px;
            font-size: 1.2em;
            color: var(--primary-blue); /* Icon color */
            transition: color 0.3s ease;
        }

        .sidebar nav a:hover {
            background-color: var(--sidebar-hover);
            color: var(--white);
            transform: translateX(5px);
        }

        .sidebar nav a:hover i {
            color: var(--accent-yellow); /* Accent color on icon hover */
        }

        .sidebar nav a.active {
            background-color: var(--primary-blue);
            color: var(--white);
            border-left: 5px solid var(--accent-yellow); /* Active indicator */
            padding-left: 20px; /* Adjust padding for border */
        }
        .sidebar nav a.active i {
             color: var(--white); /* White icon for active state */
        }

        /* Main Content Area */
        .main-content-area {
            flex-grow: 1; /* Take remaining space */
            display: flex;
            flex-direction: column;
        }

        /* Header for Main Content */
        header {
            background: var(--card-bg); /* White background for top header */
            color: var(--text-dark);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid var(--border-light);
            z-index: 99;
        }

        header .admin-title {
            font-size: 1.5em;
            font-weight: 600;
            color: var(--text-dark);
        }
        header .user-profile {
            display: flex;
            align-items: center;
            cursor: pointer;
            color: var(--text-medium);
        }
        header .user-profile i {
            font-size: 1.4em;
            margin-right: 10px;
        }
        header .user-profile span {
            font-weight: 500;
        }
        header .user-profile:hover {
            color: var(--primary-blue);
        }


        /* Dashboard Cards Section */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            padding: 30px;
            background-color: var(--bg-light-grey); /* Match body background */
        }

        .dashboard-card {
            background: var(--card-bg);
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px var(--shadow-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-left: 5px solid; /* For colored border based on type */
        }

        .dashboard-card.today { border-color: var(--accent-green); }
        .dashboard-card.yesterday { border-color: var(--accent-purple); }
        .dashboard-card.last-7-days { border-color: var(--primary-blue); }
        .dashboard-card.total { border-color: var(--accent-red); }
        .dashboard-card.users { border-color: var(--accent-orange); }
        .dashboard-card.categories { border-color: var(--text-dark); }


        .dashboard-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px var(--shadow-medium);
        }

        .card-icon {
            font-size: 2.5em;
            opacity: 0.7;
        }
        .dashboard-card.today .card-icon { color: var(--accent-green); }
        .dashboard-card.yesterday .card-icon { color: var(--accent-purple); }
        .dashboard-card.last-7-days .card-icon { color: var(--primary-blue); }
        .dashboard-card.total .card-icon { color: var(--accent-red); }
        .dashboard-card.users .card-icon { color: var(--accent-orange); }
        .dashboard-card.categories .card-icon { color: var(--text-dark); }


        .card-content {
            text-align: right;
        }

        .card-content h3 {
            font-size: 2.2em;
            margin: 0 0 5px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .card-content p {
            font-size: 1em;
            color: var(--text-medium);
            margin: 0;
            font-weight: 500;
        }

        /* Table Section */
        .table-section {
            padding: 30px;
            background-color: var(--bg-light-grey);
            flex-grow: 1; /* Allow this section to take remaining vertical space */
        }
        .table-container {
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 5px 15px var(--shadow-light);
            overflow-x: auto; /* Enable horizontal scrolling for tables on small screens */
            padding: 20px;
        }

        .table-section h2 {
            text-align: left;
            margin-bottom: 25px;
            color: var(--text-dark);
            font-size: 1.8em;
            font-weight: 600;
            padding-left: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            min-width: 700px; /* Ensure table doesn't get too squished */
        }

        table thead th {
            background-color: var(--primary-blue);
            color: var(--white);
            padding: 15px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 0.95em;
            border-bottom: 2px solid var(--secondary-dark-blue);
        }

        table tbody td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-light);
            color: var(--text-medium);
            font-size: 0.9em;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9fbfd; /* Lighter alternating row */
        }

        table tbody tr:hover {
            background-color: #eef2f7; /* Subtle hover effect */
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            color: var(--text-light);
            font-size: 0.9em;
            background-color: var(--card-bg);
            border-top: 1px solid var(--border-light);
            box-shadow: 0 -2px 10px rgba(0,0,0,0.03);
            margin-top: auto; /* Push footer to the bottom */
        }

        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .sidebar {
                width: 200px;
                padding: 15px 0;
            }
            .sidebar h2 {
                font-size: 1.6em;
            }
            .sidebar nav a {
                padding: 10px 20px;
            }
            header {
                padding: 15px 20px;
            }
            .dashboard-cards {
                padding: 20px;
                gap: 20px;
            }
            .dashboard-card {
                padding: 20px 25px;
            }
            .card-icon {
                font-size: 2em;
            }
            .card-content h3 {
                font-size: 1.8em;
            }
            .table-section {
                padding: 20px;
            }
            .table-section h2 {
                font-size: 1.6em;
            }
            table thead th, table tbody td {
                padding: 10px 12px;
                font-size: 0.85em;
            }
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column; /* Stack sidebar and main content */
            }
            .sidebar {
                width: 100%;
                height: auto; /* Allow sidebar to collapse */
                position: relative; /* No longer sticky */
                flex-direction: row; /* Layout nav items horizontally */
                justify-content: space-around;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                padding: 15px 0;
            }
            .sidebar h2 {
                display: none; /* Hide admin title on mobile sidebar */
            }
            .sidebar nav ul {
                display: flex;
                flex-wrap: wrap; /* Allow navigation items to wrap */
                justify-content: center;
                gap: 10px; /* Space between nav items */
            }
            .sidebar nav li {
                margin-bottom: 0;
            }
            .sidebar nav a {
                padding: 8px 15px;
                font-size: 0.9em;
                border-left: none; /* Remove left border */
                border-bottom: 3px solid transparent; /* Use bottom border for active state */
                transform: none; /* Remove transform */
            }
            .sidebar nav a i {
                margin-right: 8px;
                font-size: 1em;
            }
            .sidebar nav a.active {
                border-left: none;
                border-bottom: 3px solid var(--accent-yellow); /* Active indicator */
                padding-left: 15px; /* Reset padding */
            }

            .main-content-area {
                width: 100%; /* Take full width */
            }
            header {
                padding: 15px 20px;
            }
            .dashboard-cards {
                padding: 20px;
                grid-template-columns: 1fr; /* Stack cards on mobile */
            }
            .table-section {
                padding: 20px;
            }
            .table-container {
                padding: 15px;
            }
            table {
                min-width: unset; /* Allow table to shrink */
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            header .admin-title {
                font-size: 1.2em;
            }
            header .user-profile span {
                display: none; /* Hide username on very small screens */
            }
            .dashboard-card {
                flex-direction: column; /* Stack icon and content in cards */
                align-items: flex-start;
                padding: 20px;
            }
            .card-content {
                text-align: left;
                margin-top: 15px;
            }
            .card-icon {
                margin-bottom: 0;
            }
            .table-section h2 {
                font-size: 1.4em;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <h2>Admin</h2>
        <nav>
            <ul>
                <li><a href="#" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="checkin.php"><i class="fas fa-car-alt"></i> New Check-In</a></li>
                <li><a href="vehicles_by_category.php"><i class="fas fa-car-alt"></i>View Check-In Status</a></li>
                <li><a href="assigned_vehicles.php"><i class="fas fa-car-alt"></i> Vehicle Category</a></li>
                <li><a href="report.php"><i class="fas fa-chart-line"></i> Reports</a></li>
                <li><a href="search_vehicle.php"><i class="fas fa-search"></i> Search Vehicle</a></li>
                <li><a href="registered_users.php"><i class="fas fa-users"></i> Reg Users</a></li>                
                <li><a href="logout.php"><i class="fas fa-users"></i> logout</a></li>                

            </ul>
        </nav>
    </aside>

    <div class="main-content-area">
        <header>
            <!-- Calendar Section -->
<div class="table-section">
    <h2>Daily Report Calendar</h2>
    <div id="calendar"></div>
    <div id="dailyReport" style="margin-top: 20px;"></div>
</div>

    <!-- <div class="dashboard-cards">
       <div class="dashboard-card" style="border-left-color: var(--accent-green);">
        <i class="fas fa-car card-icon"></i>
        <div class="card-content">
            <h3>New Check-In</h3>
            <p>Initiate a new valet parking request for a vehicle.</p>
            <a href="checkin.php" class="btn" style="margin-top: 15px; display: inline-block; font-size: 0.9em;">Park a Car</a>
        </div>
    </div>

    <div class="dashboard-card" style="border-left-color: var(--accent-purple);">
        <i class="fas fa-search-location card-icon"></i>
        <div class="card-content">
            <h3>View Check-In Status</h3>
            <p>Track current vehicle statuses and location updates in real-time.</p>
            <a href="assigned_vehicles.php" class="btn" style="margin-top: 15px; display: inline-block; font-size: 0.9em;">View Status</a>
        </div> -->

        </header>

        <!-- <div class="dashboard-cards">
            <div class="dashboard-card today">
                <i class="fas fa-calendar-day card-icon"></i>
                <div class="card-content">
                    <h3><?php echo $today_entries; ?></h3>
                    <p>Today's Entries</p>
                </div>
            </div>
            <div class="dashboard-card yesterday">
                <i class="fas fa-calendar-minus card-icon"></i>
                <div class="card-content">
                    <h3><?php echo $yesterday_entries; ?></h3>
                    <p>Yesterday's Entries</p>
                </div>
            </div>
            <div class="dashboard-card last-7-days">
                <i class="fas fa-calendar-week card-icon"></i>
                <div class="card-content">
                    <h3><?php echo $last_7_days_entries; ?></h3>
                    <p>Last 7 Days Entries</p>
                </div>
            </div>
            <div class="dashboard-card total">
                <i class="fas fa-car-side card-icon"></i>
                <div class="card-content">
                    <h3><?php echo $total_vehicle_entries; ?></h3>
                    <p>Total Vehicle Entries</p>
                </div>
            </div>
            <div class="dashboard-card users">
                <i class="fas fa-users card-icon"></i>
                <div class="card-content">
                    <h3><?php echo $total_registered_users; ?></h3>
                    <p>Total Registered Users</p>
                </div>
            </div>
            <div class="dashboard-card categories">
                <i class="fas fa-list-alt card-icon"></i>
                <div class="card-content">
                    <h3><?php echo $listed_categories; ?></h3>
                    <p>Listed Categories</p>
                </div>
            </div>
        </div> -->
                <!-- Additional Functional Cards for Admin -->
   
    </div>
</div>

        <!-- <div class="table-section">
            <h2>Vehicle Check-In Records</h2>
            <div class="table-container">
                <?php if ($result_checkins->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Owner Name</th>
                            <th>Vehicle Number</th>
                            <th>Vehicle Type</th>
                            <th>Contact</th>
                            <th>Check-In Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result_checkins->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["id"]); ?></td>
                            <td><?php echo htmlspecialchars($row["owner_name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["vehicle_number"]); ?></td>
                            <td><?php echo htmlspecialchars($row["vehicle_type"]); ?></td>
                            <td><?php echo htmlspecialchars($row["contact"]); ?></td>
                            <td><?php echo htmlspecialchars($row["checkin_time"]); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p style="text-align: center; padding: 20px; color: var(--text-medium);">No check-in records found.</p>
                <?php endif; ?>
            </div>
        </div> -->

        <!-- <footer>
            &copy; <?php echo date("Y"); ?> Valet AI System. All rights reserved.
        </footer> -->
    </div>
<!-- <script>
  // Make the entire card clickable (New Check-In)
  document.addEventListener("DOMContentLoaded", function () {
    const newCheckInCard = document.querySelector('.dashboard-card[style*="var(--accent-green)"]');
    if (newCheckInCard) {
      newCheckInCard.style.cursor = "pointer";
      newCheckInCard.addEventListener("click", function () {
        window.location.href = "checkin.php";
      });
    }
  });
</script> -->
      <script>
  document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      height: 'auto',
      dateClick: function (info) {
        const selectedDate = info.dateStr;

        // Fetch data from PHP
        fetch('fetch_day_report.php?date=' + selectedDate)
          .then(response => response.json())
          .then(data => {
            const reportDiv = document.getElementById('dailyReport');
            if (data.success) {
              let html = `<h3>Report for ${selectedDate}</h3>`;
              html += `<p><strong>Total Vehicles:</strong> ${data.total_entries}</p>`;
              html += `<p><strong>Total Income:</strong> ₹${data.total_income}</p>`;
              html += "<table style='width:80%;margin-top:15px;border-collapse: collapse;'><thead><tr><th>ID</th><th>Owner</th><th>Vehicle</th><th>Time</th><th>Amount</th></tr></thead><tbody>";
              data.records.forEach(row => {
                html += `<tr style="border-bottom:1px solid #ddd;"><td>${row.id}</td><td>${row.owner_name}</td><td>${row.vehicle_number}</td><td>${row.checkin_time}</td><td>₹${row.amount}</td></tr>`;
              });
              html += "</tbody></table>";
              reportDiv.innerHTML = html;
            } else {
              reportDiv.innerHTML = `<p style="color:red;">No data available for ${selectedDate}</p>`;
            }
          });
      }
    });

    calendar.render();
  });
</script>
</body>
</html>

<?php
$conn->close();
?>