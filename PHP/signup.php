<?php
error_reporting(E_ALL); // Keep for development, disable in production
ini_set('display_errors', 1); // Keep for development, disable in production

$host = "localhost";
$db = "valet_system";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();

$error = ''; // Initialize error variable

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = htmlspecialchars(trim($_POST["name"])); // Trim whitespace
    $email    = strtolower(trim($_POST["email"])); // Trim and lowercase email
    $password = $_POST["password"]; // Password to be hashed
    $role     = $_POST["role"];
    $contact     = $_POST["contact"];

    // Basic validation for role selection
    if (empty($role)) {
        $error = "Please select a role.";
    } else {
        // Check if email already exists
        $check_stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        if ($check_stmt) {
            $check_stmt->bind_param("s", $email);
            $check_stmt->execute();
            $result = $check_stmt->get_result();

            if ($result->num_rows > 0) {
                $error = "Email already registered!";
            } else {
                // IMPORTANT SECURITY WARNING:
                // For a real application, HASH THE PASSWORD BEFORE STORING IT!
                // Example: $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                // Then use $hashed_password in the INSERT query.
                $stmt = $conn->prepare("INSERT INTO users (name, email, password, role ,contact) VALUES (?, ?, ?, ?,?)");
                if ($stmt) {
                    $stmt->bind_param("sssss", $name, $email, $password, $role,$contact); // Using $password directly as per your original code
                    // For secure hashing: $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

                    if ($stmt->execute()) {
                        $_SESSION["email"] = $email;
                        $_SESSION["role"]  = $role;
                        $_SESSION["contact"]  = $contact; 

                        //get id from the table

                        // Redirect based on role
                        if ($role === "admin") {
                            header("Location: admin_dashboard.php");
                        } elseif ($role === "customer") {
                            header("Location: customer_home.php");
                        } else { // Assuming 'staff' or other roles
                            header("Location: staff_dashboard.php");
                        }
                        exit(); // Always exit after header redirect
                    } else {
                        $error = "Signup failed! Please try again.";
                    }
                    $stmt->close();
                } else {
                    $error = "Failed to prepare insert statement.";
                }
            }
            $check_stmt->close();
        } else {
            $error = "Failed to prepare check email statement.";
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | Valet AI System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Theme colors for car parking feel */
            --primary-blue: #007bff; /* A standard, professional blue */
            --secondary-dark-blue: #0056b3; /* Darker blue for hover */
            --dark-text: #343a40; /* Dark grey for general text */
            --light-text: #6c757d; /* Lighter grey for hints */
            --error-red: #dc3545; /* Standard error red */
            --white: #ffffff;
            --overlay-color: rgba(0, 0, 0, 0.6); /* Darker overlay for text visibility */

            /* Colors for transparent inputs */
            --input-bg-transparent: rgba(255, 255, 255, 0.1); /* Very light, semi-transparent white */
            --input-border-transparent: rgba(255, 255, 255, 0.4); /* Semi-transparent white border */
            --input-placeholder-color: rgba(255, 255, 255, 0.7); /* Lighter placeholder */
            --input-text-color: var(--white); /* White text inside inputs */
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url('https://www.shutterstock.com/image-photo/bangkok-july-272024-car-parking-260nw-2497829221.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative; /* For the overlay */
            overflow: hidden; /* Prevent body scroll if image is larger */
        }

        /* Overlay for better readability of content over the background image */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: var(--overlay-color);
            z-index: 1; /* Ensure overlay is below the form */
        }

        form {
            background: rgba(255, 255, 255, 0.08); /* Slightly more transparent form background */
            backdrop-filter: blur(10px); /* Stronger frosted glass effect */
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4); /* More prominent shadow */
            width: 100%;
            max-width: 450px; /* Slightly wider form for more fields */
            z-index: 2; /* Ensure form is above the overlay */
            position: relative;
            animation: fadeInScale 0.8s ease-out forwards;
            border: 1px solid rgba(255, 255, 255, 0.15); /* Slightly more visible border */
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        h2 {
            font-size: 2.5em; /* Larger heading */
            color: var(--white);
            margin-bottom: 30px; /* More space below heading */
            font-weight: 700;
            text-align: center;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.4);
        }

        /* Input and Select field styling */
        input, select {
            width: calc(100% - 24px); /* Adjust width for padding and border */
            padding: 14px 12px; /* Increased padding */
            margin: 12px 0; /* Increased margin */
            
            background-color: var(--input-bg-transparent);
            border: 1px solid var(--input-border-transparent);
            border-radius: 8px;
            font-size: 1em;
            color: var(--input-text-color);
            box-sizing: border-box;
            transition: border-color 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
            -webkit-appearance: none; /* Remove default select styling for custom arrow */
            -moz-appearance: none;
            appearance: none;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary-blue);
            background-color: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.4); /* Stronger focus glow */
        }

        /* Placeholder color for transparent inputs */
        input::placeholder {
            color: var(--input-placeholder-color);
            opacity: 1; /* Firefox default is lower opacity */
        }

        /* Custom arrow for select box */
        select {
            background-image: url('data:image/svg+xml;utf8,<svg fill="%23ffffff" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/><path d="M0 0h24v24H0z" fill="none"/></svg>');
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 20px;
            padding-right: 40px; /* Make space for the arrow */
        }
        
        select option {
            background-color: rgba(44, 62, 80, 0.9); /* Dark background for options */
            color: var(--white); /* White text for options */
        }


        button {
            background-color: var(--primary-blue);
            color: var(--white);
            padding: 16px; /* Larger button */
            width: 100%;
            border: none;
            border-radius: 8px;
            font-size: 1.2em; /* Larger font */
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            margin-top: 25px; /* More space above button */
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
        }

        button:hover {
            background-color: var(--secondary-dark-blue);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
        }

        .error {
            color: var(--error-red);
            font-size: 0.95em;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 5px;
            padding: 10px;
            /* Adjust margins to align with form padding */
            margin-left: -10px;
            margin-right: -10px;
        }

        .link {
            text-align: center;
            margin-top: 25px;
            font-size: 0.95em;
            color: rgba(255, 255, 255, 0.85); /* Slightly brighter for visibility */
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .link a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .link a:hover {
            color: var(--secondary-dark-blue);
            text-decoration: underline;
        }

        /* Responsive adjustments */
        @media (max-width: 600px) {
            form {
                padding: 30px;
                margin: 0 20px;
                max-width: 90%; /* Allow form to take more width on small screens */
            }
            h2 {
                font-size: 2em;
                margin-bottom: 20px;
            }
            input, select, button {
                padding: 12px 10px;
                font-size: 1em;
            }
            .error {
                padding: 8px;
                font-size: 0.9em;
            }
        }

        @media (max-width: 400px) {
            form {
                padding: 25px;
            }
            h2 {
                font-size: 1.8em;
            }
        }
    </style>
</head>
<body>

<form method="POST">
    <h2>Create Account</h2>
    <?php if (!empty($error)) echo "<p class='error'>" . htmlspecialchars($error) . "</p>"; ?>
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="number" name="contact" placeholder="Phone number" required>
    <input type="password" name="password" placeholder="Password" required>

    <select name="role" required>
        <option value="">Select Role</option>
        <option value="customer">Customer</option>
        <option value="staff">Staff</option>
        <!-- <option value="admin">Admin</option> -->
    </select>

    <button type="submit">Sign Up</button>
    <div class="link">Already have an account? <a href="login.php">Login here</a></div>
</form>

</body>
</html>